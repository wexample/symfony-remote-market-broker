<?php

namespace Wexample\SymfonyRemoteMarketBroker\Class;

use DateTimeImmutable;
use DateTimeInterface;
use Wexample\SymfonyRemoteMarketBroker\Enum\FillSide;
use Wexample\SymfonyRemoteMarketBroker\Enum\PositionSide;
use Wexample\SymfonyRemoteMarketBroker\Helper\DecimalHelper;
use Wexample\SymfonyRemoteMarketBroker\Interface\AccountBalanceReaderInterface;
use Wexample\SymfonyRemoteMarketBroker\Interface\FeeReaderInterface;
use Wexample\SymfonyRemoteMarketBroker\Interface\FillReaderInterface;
use Wexample\SymfonyRemoteMarketBroker\Interface\OrderGatewayInterface;
use Wexample\SymfonyRemoteMarketBroker\Interface\PaperLedgerInterface;
use Wexample\SymfonyRemoteMarketBroker\Interface\PositionReaderInterface;
use Wexample\SymfonyRemoteMarketBroker\Interface\PriceReaderInterface;

/**
 * A simulated account at a broker: its orders are never sent, they are filled
 * here, at once, at the price the broker's market shows now and charged the
 * broker's own fees. Read as any account — its worth, its positions, its
 * fills —, and kept by a ledger from one request to the next.
 *
 * One way of counting for every kind of market: the account holds its cash —
 * what it started with, plus what its closed trades made, less the fees — and
 * positions marked at the current price; its worth is the cash plus what the
 * open positions would make, closed now. A position may be sold short and is
 * never refused for lack of margin: what the account risks is the operator's
 * to read, not the simulation's to forbid.
 *
 * An order is a market order, a taker's. Amounts are plain floats, written
 * back as decimal text: a simulation rounds where a broker's books would not.
 */
class PaperBroker implements AccountBalanceReaderInterface, PositionReaderInterface, FillReaderInterface, OrderGatewayInterface
{
    public const string SUFFIX = '_paper';

    /** A position smaller than this is closed: what float arithmetic leaves of a full exit. */
    private const float DUST = 1e-12;

    public function __construct(
        private readonly FeeReaderInterface $fees,
        private readonly PriceReaderInterface $prices,
        private readonly PaperLedgerInterface $ledger,
        private readonly float $startingCash = 1000.0,
        private readonly string $currencyCode = 'USD',
    ) {
    }

    /** The broker simulated, then `_paper`: `hyperliquid_paper`. */
    public function getName(): string
    {
        return $this->fees->getName().self::SUFFIX;
    }

    public function placeOrder(OrderRequest $request): AccountFill
    {
        $state = $this->state();
        $price = (float) $this->prices->readPrice($request->symbol);
        $quantity = (float) $request->quantity;
        $signed = FillSide::Buy === $request->side ? $quantity : -$quantity;
        $fee = $this->fees->readFees($request->kind)->of($price * $quantity, $quantity);

        $held = $state->positions[$request->symbol] ?? ['quantity' => 0.0, 'entryPrice' => 0.0];
        $realized = null;
        if (0.0 === $held['quantity'] || ($held['quantity'] > 0) === ($signed > 0)) {
            // Opened or added to: the entry is the average of what is held.
            $total = $held['quantity'] + $signed;
            $held = ['quantity' => $total, 'entryPrice' => ($held['quantity'] * $held['entryPrice'] + $signed * $price) / $total];
        } else {
            // Reduced, closed, or turned over: what is closed is realized at this price.
            $closed = min(abs($signed), abs($held['quantity']));
            $realized = $closed * ($price - $held['entryPrice']) * ($held['quantity'] > 0 ? 1 : -1);
            $total = $held['quantity'] + $signed;
            $held = ['quantity' => $total, 'entryPrice' => abs($signed) > abs($held['quantity']) ? $price : $held['entryPrice']];
        }
        if (abs($held['quantity']) < self::DUST) {
            unset($state->positions[$request->symbol]);
        } else {
            $state->positions[$request->symbol] = $held;
        }
        $state->cash += ($realized ?? 0.0) - $fee;

        $now = new DateTimeImmutable();
        $state->fills[] = [
            'externalId' => sprintf('%s-%d', $this->getName(), count($state->fills) + 1),
            'symbol' => $request->symbol,
            'side' => $request->side->value,
            'quantity' => $request->quantity,
            'price' => DecimalHelper::fromFloat($price),
            'fee' => DecimalHelper::fromFloat($fee),
            'realizedPnl' => null === $realized ? null : DecimalHelper::fromFloat($realized),
            'dateExecuted' => $now->format('Y-m-d\TH:i:s.vP'),
            'kind' => $request->kind->value,
        ];
        $this->ledger->save($this->getName(), $state);

        return $this->fillOf(end($state->fills), $state->currencyCode);
    }

    public function readBalance(): AccountBalance
    {
        $state = $this->state();
        $open = 0.0;
        foreach ($state->positions as $symbol => $position) {
            $open += $position['quantity'] * ((float) $this->prices->readPrice($symbol) - $position['entryPrice']);
        }

        return new AccountBalance(DecimalHelper::fromFloat($state->cash + $open), $state->currencyCode, DecimalHelper::fromFloat($state->cash));
    }

    public function readPositions(): iterable
    {
        $state = $this->state();
        $positions = [];
        foreach ($state->positions as $symbol => $position) {
            $price = (float) $this->prices->readPrice($symbol);
            $positions[] = new AccountPosition(
                $symbol,
                $position['quantity'] > 0 ? PositionSide::Long : PositionSide::Short,
                DecimalHelper::fromFloat(abs($position['quantity'])),
                $state->currencyCode,
                DecimalHelper::fromFloat($position['entryPrice']),
                DecimalHelper::fromFloat($price),
                DecimalHelper::fromFloat($position['quantity'] * ($price - $position['entryPrice'])),
            );
        }

        return $positions;
    }

    public function readFills(
        DateTimeInterface $from,
        ?DateTimeInterface $to = null
    ): iterable {
        // Loaded once, its currency read with its fills: asked of the ledger for each of them, the whole
        // account — every fill it keeps — would be loaded as many times as it has fills.
        $state = $this->state();
        $fills = array_map(fn (array $fill): AccountFill => $this->fillOf($fill, $state->currencyCode), $state->fills);

        return array_values(array_filter(
            $fills,
            static fn (AccountFill $fill): bool => $fill->dateExecuted >= $from && (null === $to || $fill->dateExecuted <= $to),
        ));
    }

    /** The account as the ledger holds it, opened with its starting cash the first time. */
    private function state(): PaperAccountState
    {
        return $this->ledger->load($this->getName()) ?? new PaperAccountState($this->startingCash, $this->currencyCode);
    }

    /**
     * @param array<string, mixed> $fill         as `placeOrder()` wrote it
     * @param string               $currencyCode the account's, its fees being charged in it
     */
    private function fillOf(
        array $fill,
        string $currencyCode
    ): AccountFill {
        return new AccountFill(
            $fill['externalId'],
            $fill['symbol'],
            FillSide::from($fill['side']),
            $fill['quantity'],
            $fill['price'],
            $fill['fee'],
            $currencyCode,
            new DateTimeImmutable($fill['dateExecuted']),
            null,
            $fill['realizedPnl'],
            $fill,
        );
    }
}

<?php

namespace Wexample\SymfonyRemoteMarketBroker\Class;

use DateTimeInterface;
use Wexample\SymfonyRemoteMarketBroker\Enum\MarketKind;
use Wexample\SymfonyRemoteMarketBroker\Exception\BrokerException;
use Wexample\SymfonyRemoteMarketBroker\Interface\AccountBalanceReaderInterface;
use Wexample\SymfonyRemoteMarketBroker\Interface\BalanceHistoryReaderInterface;
use Wexample\SymfonyRemoteMarketBroker\Interface\FeeReaderInterface;
use Wexample\SymfonyRemoteMarketBroker\Interface\FillReaderInterface;
use Wexample\SymfonyRemoteMarketBroker\Interface\PositionReaderInterface;
use Wexample\SymfonyRemoteMarketBroker\Interface\PriceReaderInterface;

/**
 * An in-memory account offering every capability, for tests and demos.
 *
 * Tests set what it holds — `balance`, its `history`, `positions`, `fills` —, its `prices` and
 * `fees`, and make it fail
 * with `unreachable`, as a broker out of reach would: every reading then throws.
 */
class FakeBroker implements AccountBalanceReaderInterface, BalanceHistoryReaderInterface, PositionReaderInterface, FillReaderInterface, FeeReaderInterface, PriceReaderInterface
{
    /** @var list<AccountBalance> */
    public array $history = [];

    /** @var list<AccountPosition> */
    public array $positions = [];

    /** @var list<AccountFill> */
    public array $fills = [];

    /** @var array<string, string> by symbol */
    public array $prices = [];

    public BrokerFees $fees;

    /** The reason every reading fails, or null while it answers. */
    public ?string $unreachable = null;

    public function __construct(
        private readonly string $name = 'fake',
        public AccountBalance $balance = new AccountBalance('1000', 'USD'),
    ) {
        $this->fees = new BrokerFees(0.0002, 0.0005, 'USD');
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function readFees(MarketKind $kind): BrokerFees
    {
        $this->answer();

        return $this->fees;
    }

    public function readPrice(string $symbol): string
    {
        $this->answer();

        return $this->prices[$symbol] ?? throw new BrokerException(sprintf('No price for %s.', $symbol));
    }

    public function readBalance(): AccountBalance
    {
        $this->answer();

        return $this->balance;
    }

    public function readBalanceHistory(DateTimeInterface $from): iterable
    {
        $this->answer();
        $since = array_filter($this->history, static fn (AccountBalance $point): bool => $point->readAt >= $from);
        usort($since, static fn (AccountBalance $first, AccountBalance $second): int => $first->readAt <=> $second->readAt);

        return $since;
    }

    public function readPositions(): iterable
    {
        $this->answer();

        return $this->positions;
    }

    public function readFills(
        DateTimeInterface $from,
        ?DateTimeInterface $to = null
    ): iterable {
        $this->answer();
        $within = array_filter(
            $this->fills,
            static fn (AccountFill $fill): bool => $fill->dateExecuted >= $from && (null === $to || $fill->dateExecuted <= $to),
        );
        usort($within, static fn (AccountFill $first, AccountFill $second): int => $first->dateExecuted <=> $second->dateExecuted);

        return $within;
    }

    private function answer(): void
    {
        if (null !== $this->unreachable) {
            throw new BrokerException($this->unreachable);
        }
    }
}

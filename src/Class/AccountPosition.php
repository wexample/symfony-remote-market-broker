<?php

namespace Wexample\SymfonyRemoteMarketBroker\Class;

use Wexample\SymfonyRemoteMarketBroker\Enum\PositionSide;
use Wexample\SymfonyRemoteMarketBroker\Helper\DecimalHelper;

/**
 * A position open on an account, whoever opened it.
 *
 * `symbol` is the broker's own (`BTC` on Hyperliquid, `SPY` at Alpaca): the app
 * maps it to its markets. `quantity` is how much of the asset is held, above
 * zero whatever the side. Prices are in the market's quote currency,
 * `unrealizedPnl` in the account's (`currencyCode`) — what it would gain or
 * lose, closed now. All decimal text.
 */
final readonly class AccountPosition
{
    public string $quantity;

    public ?string $entryPrice;

    public ?string $markPrice;

    public ?string $unrealizedPnl;

    /**
     * @param float|null           $leverage what the broker applies to it, when it says
     * @param array<string, mixed> $data     the broker's own answer
     */
    public function __construct(
        public string $symbol,
        public PositionSide $side,
        string $quantity,
        public string $currencyCode,
        ?string $entryPrice = null,
        ?string $markPrice = null,
        ?string $unrealizedPnl = null,
        public ?float $leverage = null,
        public array $data = [],
    ) {
        $this->quantity = DecimalHelper::positive($quantity, 'quantity');
        $this->entryPrice = null === $entryPrice ? null : DecimalHelper::decimal($entryPrice, 'entryPrice');
        $this->markPrice = null === $markPrice ? null : DecimalHelper::decimal($markPrice, 'markPrice');
        $this->unrealizedPnl = null === $unrealizedPnl ? null : DecimalHelper::decimal($unrealizedPnl, 'unrealizedPnl');
    }
}

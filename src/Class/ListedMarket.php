<?php

namespace Wexample\SymfonyRemoteMarketBroker\Class;

use Wexample\SymfonyRemoteMarketBroker\Enum\MarketKind;
use Wexample\SymfonyRemoteMarketBroker\Helper\DecimalHelper;

/**
 * A market a broker lists: what an account there can trade.
 *
 * `symbol` is the broker's own (`BTC-USDT-SWAP` on OKX, `SPY` at Alpaca), what an
 * order names; `baseAsset` and `quoteAsset` say what it trades, as the broker
 * writes them — the app maps them to its markets. Its smallest order
 * (`minNotional`, in the quote; `minQuantity`), the steps its quantities and
 * prices move by, all decimal text, where the broker says them; `maxLeverage`
 * on a market traded on margin.
 */
final readonly class ListedMarket
{
    public ?string $minNotional;

    public ?string $minQuantity;

    public ?string $quantityStep;

    public ?string $priceStep;

    /**
     * @param array<string, mixed> $data the broker's own answer
     */
    public function __construct(
        public string $symbol,
        public string $baseAsset,
        public string $quoteAsset,
        public MarketKind $kind,
        ?string $minNotional = null,
        ?string $minQuantity = null,
        ?string $quantityStep = null,
        ?string $priceStep = null,
        public ?float $maxLeverage = null,
        public array $data = [],
    ) {
        $this->minNotional = null === $minNotional ? null : DecimalHelper::decimal($minNotional, 'minNotional');
        $this->minQuantity = null === $minQuantity ? null : DecimalHelper::decimal($minQuantity, 'minQuantity');
        $this->quantityStep = null === $quantityStep ? null : DecimalHelper::decimal($quantityStep, 'quantityStep');
        $this->priceStep = null === $priceStep ? null : DecimalHelper::decimal($priceStep, 'priceStep');
    }
}

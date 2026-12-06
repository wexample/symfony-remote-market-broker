<?php

namespace Wexample\SymfonyRemoteMarketBroker\Class;

use Wexample\SymfonyRemoteMarketBroker\Enum\FillSide;
use Wexample\SymfonyRemoteMarketBroker\Enum\MarketKind;
use Wexample\SymfonyRemoteMarketBroker\Helper\DecimalHelper;

/**
 * An order at the market: so much of a symbol bought or sold now, at the
 * price the book gives. `symbol` is the broker's own; `quantity` is above
 * zero, the side says which way.
 */
final readonly class OrderRequest
{
    public string $quantity;

    public function __construct(
        public string $symbol,
        public FillSide $side,
        string $quantity,
        public MarketKind $kind = MarketKind::Spot,
    ) {
        $this->quantity = DecimalHelper::positive($quantity, 'quantity');
    }
}

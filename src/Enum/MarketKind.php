<?php

namespace Wexample\SymfonyRemoteMarketBroker\Enum;

/**
 * What kind of market an order is placed on: what a broker's fees depend on.
 */
enum MarketKind: string
{
    /** An asset bought outright — a crypto on a spot market. */
    case Spot = 'spot';

    /** A perpetual contract, on margin. */
    case Perpetual = 'perpetual';

    /** A dated futures contract. */
    case Future = 'future';

    /** A share, or a fund quoted as one. */
    case Stock = 'stock';

    /** A currency pair. */
    case Forex = 'forex';

    /** A contract for difference on an index, a metal, a share. */
    case Cfd = 'cfd';
}

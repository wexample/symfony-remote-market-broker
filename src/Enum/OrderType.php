<?php

namespace Wexample\SymfonyRemoteMarketBroker\Enum;

/**
 * The orders a broker takes: at the market, at a limit price, or waiting for a
 * trigger price before going to the market (`stop_market`) or to a limit
 * (`stop_limit`).
 */
enum OrderType: string
{
    case Market = 'market';
    case Limit = 'limit';
    case StopMarket = 'stop_market';
    case StopLimit = 'stop_limit';
}

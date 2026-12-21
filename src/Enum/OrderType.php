<?php

namespace Wexample\SymfonyRemoteMarketBroker\Enum;

/**
 * The orders a broker takes: at the market, at a limit price, or waiting for a
 * trigger price before going to the market — a stop, set off as the price
 * moves against the position it closes (`stop_market`), a target, set off as
 * it moves its way (`take_profit_market`) — or to a limit (`stop_limit`).
 */
enum OrderType: string
{
    case Market = 'market';
    case Limit = 'limit';
    case StopMarket = 'stop_market';
    case StopLimit = 'stop_limit';
    case TakeProfitMarket = 'take_profit_market';
}

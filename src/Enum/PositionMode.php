<?php

namespace Wexample\SymfonyRemoteMarketBroker\Enum;

/**
 * How an account holds positions on one market: `net`, one position, a buy
 * and a sell offsetting each other (Hyperliquid); `hedge`, a long and a short
 * side by side, each closed on its own (OKX in long/short mode, futures at
 * Binance or MEXC).
 */
enum PositionMode: string
{
    case Net = 'net';
    case Hedge = 'hedge';
}

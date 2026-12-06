<?php

namespace Wexample\SymfonyRemoteMarketBroker\Enum;

/**
 * Which way an execution went — whether it opened, added to or closed a
 * position is the position's affair, not the fill's.
 */
enum FillSide: string
{
    case Buy = 'buy';

    case Sell = 'sell';
}

<?php

namespace Wexample\SymfonyRemoteMarketBroker\Enum;

/**
 * Which way an open position bets.
 */
enum PositionSide: string
{
    /** Bought: gains as the price rises. */
    case Long = 'long';

    /** Sold short: gains as the price falls. */
    case Short = 'short';
}

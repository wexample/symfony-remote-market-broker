<?php

namespace Wexample\SymfonyRemoteMarketBroker\Interface;

use Wexample\SymfonyRemoteMarketBroker\Enum\PositionMode;

/**
 * A broker whose accounts may hold positions more than one way
 * (`BrokerCapabilities::$positionModes`), and that says which way this one
 * is set — its owner's choice at the broker, read rather than declared again
 * in the app. One that holds positions a single way has nothing to say: its
 * capabilities' first mode is the account's.
 */
interface PositionModeReaderInterface extends BrokerInterface
{
    public function readPositionMode(): PositionMode;
}

<?php

namespace Wexample\SymfonyRemoteMarketBroker\Interface;

use Wexample\SymfonyRemoteMarketBroker\Class\BrokerCapabilities;

/**
 * A broker that says what its accounts may do (`BrokerCapabilities`): the app
 * offers no more.
 */
interface CapabilityReaderInterface extends BrokerInterface
{
    public function readCapabilities(): BrokerCapabilities;
}

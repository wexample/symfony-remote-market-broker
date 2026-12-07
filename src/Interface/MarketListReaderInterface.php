<?php

namespace Wexample\SymfonyRemoteMarketBroker\Interface;

use Wexample\SymfonyRemoteMarketBroker\Class\ListedMarket;
use Wexample\SymfonyRemoteMarketBroker\Exception\BrokerException;

/**
 * A broker whose markets are known: every one it lists and trades now, read
 * from its own API — public where the broker publishes it, so no key is
 * needed. What tells the app where a market can be bought, and at what
 * smallest order.
 */
interface MarketListReaderInterface extends BrokerInterface
{
    /**
     * @return list<ListedMarket>
     *
     * @throws BrokerException the broker could not be asked
     */
    public function readMarkets(): array;
}

<?php

namespace Wexample\SymfonyRemoteMarketBroker\Interface;

use Wexample\SymfonyRemoteMarketBroker\Exception\BrokerException;

/**
 * Where the price of a broker's market is read now: the broker itself, or
 * whatever the app holds of its markets — its own bars — under the broker's
 * name. What a paper order is filled at.
 */
interface PriceReaderInterface extends BrokerInterface
{
    /**
     * @param string $symbol the broker's own
     *
     * @return string the last price, decimal text, in the market's quote currency
     *
     * @throws BrokerException no such market, or no price now
     */
    public function readPrice(string $symbol): string;
}

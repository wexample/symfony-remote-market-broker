<?php

namespace Wexample\SymfonyRemoteMarketBroker\Interface;

use Wexample\SymfonyRemoteMarketBroker\Enum\StockExchange;
use Wexample\SymfonyRemoteMarketBroker\Exception\BrokerException;

/**
 * A broker telling where what one of its markets trades is quoted — a share
 * traded there around the clock, whose own exchange opens and closes —, one
 * market at a time. Public where the broker publishes it, so no key is needed.
 */
interface StockExchangeReaderInterface extends BrokerInterface
{
    /**
     * @return StockExchange|null none when the broker names none
     *
     * @throws BrokerException out of reach, refused, or naming an exchange not known here
     */
    public function readStockExchange(string $symbol): ?StockExchange;
}

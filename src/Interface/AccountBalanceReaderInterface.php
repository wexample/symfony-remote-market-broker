<?php

namespace Wexample\SymfonyRemoteMarketBroker\Interface;

use Wexample\SymfonyRemoteMarketBroker\Class\AccountBalance;
use Wexample\SymfonyRemoteMarketBroker\Exception\BrokerException;

/**
 * A broker whose account's worth can be read now: what a portfolio's history
 * is made of, one reading after another.
 */
interface AccountBalanceReaderInterface extends BrokerInterface
{
    /**
     * @throws BrokerException the broker refused, or answered what cannot be read
     */
    public function readBalance(): AccountBalance;
}

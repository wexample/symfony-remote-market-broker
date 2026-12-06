<?php

namespace Wexample\SymfonyRemoteMarketBroker\Interface;

use Wexample\SymfonyRemoteMarketBroker\Class\BrokerFees;
use Wexample\SymfonyRemoteMarketBroker\Enum\MarketKind;
use Wexample\SymfonyRemoteMarketBroker\Exception\BrokerException;

/**
 * A broker whose fees are known: the account's own tier where its API says
 * it, its published schedule otherwise. What a paper account is charged.
 */
interface FeeReaderInterface extends BrokerInterface
{
    /**
     * @throws BrokerException the broker does not trade that kind of market, or could not be asked
     */
    public function readFees(MarketKind $kind): BrokerFees;
}

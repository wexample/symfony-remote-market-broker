<?php

namespace Wexample\SymfonyRemoteMarketBroker\Interface;

use Wexample\SymfonyRemoteMarketBroker\Class\AccountPosition;
use Wexample\SymfonyRemoteMarketBroker\Exception\BrokerException;

/**
 * A broker whose open positions can be read now, whoever opened them — a
 * strategy, or its owner by hand.
 */
interface PositionReaderInterface extends BrokerInterface
{
    /**
     * @return iterable<AccountPosition> none when the account is flat
     *
     * @throws BrokerException
     */
    public function readPositions(): iterable;
}

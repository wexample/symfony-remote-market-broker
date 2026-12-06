<?php

namespace Wexample\SymfonyRemoteMarketBroker\Interface;

use DateTimeInterface;
use Wexample\SymfonyRemoteMarketBroker\Class\AccountFill;
use Wexample\SymfonyRemoteMarketBroker\Exception\BrokerException;

/**
 * A broker whose executions can be read back, whoever placed the orders: what
 * a trade made by hand is known by.
 */
interface FillReaderInterface extends BrokerInterface
{
    /**
     * Executions in [from, to], oldest first; to the present when `to` is null.
     * A broker keeping a shorter history than asked gives what it still has.
     *
     * @return iterable<AccountFill>
     *
     * @throws BrokerException
     */
    public function readFills(
        DateTimeInterface $from,
        ?DateTimeInterface $to = null
    ): iterable;
}

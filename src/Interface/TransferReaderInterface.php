<?php

namespace Wexample\SymfonyRemoteMarketBroker\Interface;

use DateTimeInterface;
use Wexample\SymfonyRemoteMarketBroker\Class\AccountTransfer;
use Wexample\SymfonyRemoteMarketBroker\Exception\BrokerException;

/**
 * A broker whose deposits and withdrawals can be read back: what tells money
 * brought or taken away — or moved to another broker — from money made or
 * lost trading.
 */
interface TransferReaderInterface extends BrokerInterface
{
    /**
     * Transfers in [from, to], oldest first; to the present when `to` is
     * null. Only the completed ones: a withdrawal refused, or still waiting
     * at the broker, has moved nothing yet. A broker keeping a shorter history
     * than asked gives what it still has.
     *
     * @return iterable<AccountTransfer>
     *
     * @throws BrokerException
     */
    public function readTransfers(
        DateTimeInterface $from,
        ?DateTimeInterface $to = null
    ): iterable;
}

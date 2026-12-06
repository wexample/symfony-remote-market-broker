<?php

namespace Wexample\SymfonyRemoteMarketBroker\Interface;

use DateTimeInterface;
use Wexample\SymfonyRemoteMarketBroker\Class\AccountBalance;
use Wexample\SymfonyRemoteMarketBroker\Exception\BrokerException;

/**
 * A broker that keeps its account's worth over time itself: what fills a
 * portfolio's history back to before the app first read it.
 */
interface BalanceHistoryReaderInterface extends BrokerInterface
{
    /**
     * The account's worth since `from`, oldest first, at the broker's own pace
     * — a point an hour, a day —, each an AccountBalance read at its time.
     *
     * @return iterable<AccountBalance>
     *
     * @throws BrokerException
     */
    public function readBalanceHistory(DateTimeInterface $from): iterable;
}

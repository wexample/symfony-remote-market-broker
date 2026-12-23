<?php

namespace Wexample\SymfonyRemoteMarketBroker\Interface;

use DateTimeInterface;
use Wexample\SymfonyRemoteMarketBroker\Class\FundingRate;
use Wexample\SymfonyRemoteMarketBroker\Class\MarketContext;
use Wexample\SymfonyRemoteMarketBroker\Exception\BrokerException;

/**
 * A broker of perpetual markets telling what they are beyond their price —
 * their funding, what is held open on them, their premium —: now, all its
 * perpetuals at once; and the fundings one paid, past. Public where the
 * broker publishes it, so no key is needed.
 */
interface MarketContextReaderInterface extends BrokerInterface
{
    /**
     * Each of its perpetual markets as it is now, by the broker's own symbol.
     *
     * @return list<MarketContext>
     *
     * @throws BrokerException out of reach, or refused
     */
    public function readMarketContexts(): array;

    /**
     * The fundings that market paid in [from, to] — to the present when `to`
     * is null —, oldest first. A broker keeping a shorter history than asked
     * gives what it still has.
     *
     * @return list<FundingRate>
     *
     * @throws BrokerException no such market, out of reach, or refused
     */
    public function readFundingHistory(string $symbol, DateTimeInterface $from, ?DateTimeInterface $to = null): array;
}

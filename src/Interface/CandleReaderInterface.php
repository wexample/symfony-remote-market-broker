<?php

namespace Wexample\SymfonyRemoteMarketBroker\Interface;

use DateTimeInterface;
use Wexample\SymfonyRemoteMarketBroker\Class\MarketCandle;
use Wexample\SymfonyRemoteMarketBroker\Exception\BrokerException;

/**
 * A broker whose markets' past prices can be read, bar by bar: what a market's
 * chart is drawn from. Public where the broker publishes it, so no key is
 * needed.
 */
interface CandleReaderInterface extends BrokerInterface
{
    /** The width of a bar, in seconds, any broker reading candles gives: a minute up to a week. */
    public const array SECONDS = [60, 300, 900, 3600, 14400, 86400, 604800];

    /**
     * The bars of that market (the broker's own symbol), `seconds` wide — one
     * of `SECONDS` —, that opened in [from, to], oldest first; to the present
     * when `to` is null, the bar still open included. A broker keeping a
     * shorter history than asked gives what it still has.
     *
     * @return list<MarketCandle>
     *
     * @throws BrokerException no such market, or no such width at that broker
     */
    public function readCandles(
        string $symbol,
        int $seconds,
        DateTimeInterface $from,
        ?DateTimeInterface $to = null
    ): array;
}

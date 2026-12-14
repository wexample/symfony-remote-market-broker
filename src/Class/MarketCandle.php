<?php

namespace Wexample\SymfonyRemoteMarketBroker\Class;

use DateTimeImmutable;
use Wexample\SymfonyRemoteMarketBroker\Helper\DecimalHelper;

/**
 * One bar of a market as its broker keeps it: what was traded over
 * `seconds`, from `openedAt` — its first, highest, lowest and last price, in
 * the market's quote currency, and its volume in the base asset when the
 * broker says it. All decimal text.
 */
final readonly class MarketCandle
{
    public string $open;

    public string $high;

    public string $low;

    public string $close;

    public ?string $volume;

    /**
     * @param array<string, mixed> $data the broker's own answer
     */
    public function __construct(
        public DateTimeImmutable $openedAt,
        public int $seconds,
        string $open,
        string $high,
        string $low,
        string $close,
        ?string $volume = null,
        public array $data = [],
    ) {
        $this->open = DecimalHelper::decimal($open, 'open');
        $this->high = DecimalHelper::decimal($high, 'high');
        $this->low = DecimalHelper::decimal($low, 'low');
        $this->close = DecimalHelper::decimal($close, 'close');
        $this->volume = null === $volume ? null : DecimalHelper::decimal($volume, 'volume');
    }
}

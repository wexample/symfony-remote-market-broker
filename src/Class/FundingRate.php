<?php

namespace Wexample\SymfonyRemoteMarketBroker\Class;

use DateTimeImmutable;
use Wexample\SymfonyRemoteMarketBroker\Helper\DecimalHelper;

/**
 * A funding a perpetual market paid (`paidAt`): the rate, a fraction of the
 * position one side paid the other for the period before — positive, the
 * buyers paid the sellers —, and the premium it was drawn from when the
 * broker says it. Decimal text.
 */
final readonly class FundingRate
{
    public string $rate;
    public ?string $premium;

    /**
     * @param array<string, mixed> $data the broker's own answer
     */
    public function __construct(
        public string $symbol,
        public DateTimeImmutable $paidAt,
        string $rate,
        ?string $premium = null,
        public array $data = [],
    ) {
        $this->rate = DecimalHelper::decimal($rate, 'rate');
        $this->premium = null === $premium ? null : DecimalHelper::decimal($premium, 'premium');
    }
}

<?php

namespace Wexample\SymfonyRemoteMarketBroker\Class;

use DateTimeImmutable;
use Wexample\SymfonyRemoteMarketBroker\Helper\DecimalHelper;

/**
 * What a perpetual market is now beyond its price, as its broker says it at
 * one moment (`readAt`): the funding rate in force — what one side pays the
 * other an hour, a fraction of the position (`0.0000125`) —, how much is
 * held open on it (`openInterest`, in its base asset), the premium of the
 * contract over the index it follows, its mark and that index's price. Each
 * null where the broker says nothing of it. All decimal text.
 */
final readonly class MarketContext
{
    public ?string $fundingRate;
    public ?string $openInterest;
    public ?string $premium;
    public ?string $markPrice;
    public ?string $oraclePrice;

    /**
     * @param array<string, mixed> $data the broker's own answer
     */
    public function __construct(
        public string $symbol,
        public DateTimeImmutable $readAt,
        ?string $fundingRate = null,
        ?string $openInterest = null,
        ?string $premium = null,
        ?string $markPrice = null,
        ?string $oraclePrice = null,
        public array $data = [],
    ) {
        $this->fundingRate = null === $fundingRate ? null : DecimalHelper::decimal($fundingRate, 'fundingRate');
        $this->openInterest = null === $openInterest ? null : DecimalHelper::decimal($openInterest, 'openInterest');
        $this->premium = null === $premium ? null : DecimalHelper::decimal($premium, 'premium');
        $this->markPrice = null === $markPrice ? null : DecimalHelper::decimal($markPrice, 'markPrice');
        $this->oraclePrice = null === $oraclePrice ? null : DecimalHelper::decimal($oraclePrice, 'oraclePrice');
    }
}

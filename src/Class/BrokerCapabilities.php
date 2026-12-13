<?php

namespace Wexample\SymfonyRemoteMarketBroker\Class;

use Wexample\SymfonyRemoteMarketBroker\Enum\MarginMode;
use Wexample\SymfonyRemoteMarketBroker\Enum\OrderType;
use Wexample\SymfonyRemoteMarketBroker\Enum\PositionMode;

/**
 * What a broker lets an account do, said rather than supposed: whether it
 * sells short, how it holds positions, the most it lends, what backs a
 * position, the orders it takes. An interface offers no more than this.
 *
 * Its markets may each allow less — a lower leverage, isolated margin alone
 * (`ListedMarket`) —, its accounts hold one of the `positionModes` its owner
 * chose.
 *
 * MIRROR: trader `trader.venue.broker_capabilities.BrokerCapabilities`.
 */
final readonly class BrokerCapabilities
{
    /**
     * @param list<PositionMode> $positionModes the ones an account may be in, the default first
     * @param list<MarginMode>   $marginModes
     * @param list<OrderType>    $orderTypes
     */
    public function __construct(
        public bool $canShort,
        public array $positionModes,
        public int $maxLeverage,
        public array $marginModes,
        public array $orderTypes,
    ) {
    }

    public function allowsHedging(): bool
    {
        return in_array(PositionMode::Hedge, $this->positionModes, true);
    }

    /** @return array<string, mixed> what a page reads, the enums by value */
    public function toArray(): array
    {
        $values = static fn (array $cases): array => array_map(static fn (\BackedEnum $case): string => $case->value, $cases);

        return [
            'canShort' => $this->canShort,
            'positionModes' => $values($this->positionModes),
            'maxLeverage' => $this->maxLeverage,
            'marginModes' => $values($this->marginModes),
            'orderTypes' => $values($this->orderTypes),
        ];
    }
}

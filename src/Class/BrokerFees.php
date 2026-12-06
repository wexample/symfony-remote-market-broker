<?php

namespace Wexample\SymfonyRemoteMarketBroker\Class;

/**
 * What a broker charges an order on one kind of market: a share of its value
 * — `takerRate` for an order taking what the book offers, `makerRate` for one
 * resting in it, 0.00045 for 0.045 % —, an amount a unit traded (`perUnit`: a
 * share, a contract), and never under `minimum` an order. Amounts are in
 * `currencyCode`. A negative `makerRate` is a rebate.
 */
final readonly class BrokerFees
{
    public function __construct(
        public float $makerRate,
        public float $takerRate,
        public string $currencyCode,
        public float $perUnit = 0.0,
        public float $minimum = 0.0,
    ) {
    }

    /**
     * @param float $notional what the order is worth, in the fees' currency
     * @param float $quantity how many units it trades
     *
     * @return float what it costs; negative for a rebate, which a minimum does not apply to
     */
    public function of(
        float $notional,
        float $quantity,
        bool $taker = true
    ): float {
        $fee = abs($notional) * ($taker ? $this->takerRate : $this->makerRate) + abs($quantity) * $this->perUnit;

        return $fee < 0 ? $fee : max($fee, $this->minimum);
    }
}

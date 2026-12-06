<?php

namespace Wexample\SymfonyRemoteMarketBroker\Class;

use DateTimeImmutable;
use Wexample\SymfonyRemoteMarketBroker\Helper\DecimalHelper;

/**
 * What an account is worth at a moment, as its broker says: one point of a
 * portfolio's history.
 *
 * `equity` is the whole account, its open positions marked at their current
 * price — what it would hold, all closed now. `available` is what can be
 * engaged or withdrawn now, when the broker says it. Both are decimal text, in
 * `currencyCode`: the account's own currency (USDC on Hyperliquid, EUR on an
 * IBKR account kept in euros), converted by none of this.
 */
final readonly class AccountBalance
{
    public string $equity;

    public ?string $available;

    /**
     * @param array<string, mixed> $data the broker's own answer, kept for what these fields do not say
     */
    public function __construct(
        string $equity,
        public string $currencyCode,
        ?string $available = null,
        public DateTimeImmutable $readAt = new DateTimeImmutable(),
        public array $data = [],
    ) {
        $this->equity = DecimalHelper::decimal($equity, 'equity');
        $this->available = null === $available ? null : DecimalHelper::decimal($available, 'available');
    }
}

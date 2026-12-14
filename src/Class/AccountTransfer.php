<?php

namespace Wexample\SymfonyRemoteMarketBroker\Class;

use DateTimeImmutable;
use Wexample\SymfonyRemoteMarketBroker\Enum\TransferDirection;
use Wexample\SymfonyRemoteMarketBroker\Helper\DecimalHelper;

/**
 * Money that crossed an account's edge — deposited into it, or withdrawn from
 * it —, wherever it came from or went: a bank, a wallet, another broker. A
 * move inside the account (Hyperliquid's spot to perps, a sub-account of the
 * same owner read as one) is none.
 *
 * `externalId` is the broker's own and stays the same from one reading to the
 * next: what tells a transfer already known. `amount` is above zero, in
 * `currencyCode` — the asset that moved, `USDC`, `USD`, `EUR` —, as it left or
 * reached the account; `fee`, what the broker kept on it, in the same
 * currency, zero when none is said. `address` is where it went or came from
 * when the broker says it — a chain address, an IBAN's end —, `txId` the
 * chain's transaction when there is one: what a withdrawal here and a deposit
 * elsewhere are matched by, past their amount. All decimal text.
 */
final readonly class AccountTransfer
{
    public string $amount;

    public string $fee;

    /**
     * @param array<string, mixed> $data the broker's own answer
     */
    public function __construct(
        public string $externalId,
        public TransferDirection $direction,
        string $amount,
        public string $currencyCode,
        public DateTimeImmutable $occurredAt,
        string $fee = '0',
        public ?string $address = null,
        public ?string $txId = null,
        public array $data = [],
    ) {
        $this->amount = DecimalHelper::positive($amount, 'amount');
        $this->fee = DecimalHelper::decimal($fee, 'fee');
    }
}

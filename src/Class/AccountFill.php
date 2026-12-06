<?php

namespace Wexample\SymfonyRemoteMarketBroker\Class;

use DateTimeImmutable;
use Wexample\SymfonyRemoteMarketBroker\Enum\FillSide;
use Wexample\SymfonyRemoteMarketBroker\Helper\DecimalHelper;

/**
 * One execution on an account, whoever placed its order: a strategy's, or its
 * owner's by hand.
 *
 * `externalId` is the broker's own and stays the same from one reading to the
 * next: what tells a fill already known. `quantity` is above zero, `price` in
 * the market's quote currency. `fee` is what the broker kept, in
 * `feeCurrencyCode` — negative for a rebate. `realizedPnl`, when the broker
 * says it, is what the fill closed of a position gained or lost. All decimal
 * text.
 */
final readonly class AccountFill
{
    public string $quantity;

    public string $price;

    public string $fee;

    public ?string $realizedPnl;

    /**
     * @param array<string, mixed> $data the broker's own answer
     */
    public function __construct(
        public string $externalId,
        public string $symbol,
        public FillSide $side,
        string $quantity,
        string $price,
        string $fee,
        public string $feeCurrencyCode,
        public DateTimeImmutable $dateExecuted,
        public ?string $orderId = null,
        ?string $realizedPnl = null,
        public array $data = [],
    ) {
        $this->quantity = DecimalHelper::positive($quantity, 'quantity');
        $this->price = DecimalHelper::positive($price, 'price');
        $this->fee = DecimalHelper::decimal($fee, 'fee');
        $this->realizedPnl = null === $realizedPnl ? null : DecimalHelper::decimal($realizedPnl, 'realizedPnl');
    }
}

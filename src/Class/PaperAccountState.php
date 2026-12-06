<?php

namespace Wexample\SymfonyRemoteMarketBroker\Class;

/**
 * What a paper account holds: its cash — what it started with, plus what its
 * closed trades made, less the fees —, its open positions and the fills that
 * made them. Plain numbers: a simulation, not a broker's books.
 */
final class PaperAccountState
{
    /**
     * @param array<string, array{quantity: float, entryPrice: float}> $positions by symbol; `quantity` above zero bought, under zero sold short
     * @param list<array<string, mixed>>                               $fills     oldest first, each as `fillOf()` reads it
     */
    public function __construct(
        public float $cash,
        public string $currencyCode,
        public array $positions = [],
        public array $fills = [],
    ) {
    }

    /**
     * @return array{cash: float, currencyCode: string, positions: array<string, array{quantity: float, entryPrice: float}>, fills: list<array<string, mixed>>}
     */
    public function toArray(): array
    {
        return ['cash' => $this->cash, 'currencyCode' => $this->currencyCode, 'positions' => $this->positions, 'fills' => $this->fills];
    }

    /**
     * @param array<string, mixed> $data as `toArray()` gave it
     */
    public static function fromArray(array $data): self
    {
        return new self((float) $data['cash'], (string) $data['currencyCode'], $data['positions'] ?? [], $data['fills'] ?? []);
    }
}

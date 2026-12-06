<?php

namespace Wexample\SymfonyRemoteMarketBroker\Class;

use Wexample\SymfonyRemoteMarketBroker\Interface\PaperLedgerInterface;

/**
 * Paper accounts kept for the life of the process: tests, demos, and the
 * default until an app stores them.
 */
class InMemoryPaperLedger implements PaperLedgerInterface
{
    /** @var array<string, array<string, mixed>> */
    private array $states = [];

    public function load(string $account): ?PaperAccountState
    {
        return isset($this->states[$account]) ? PaperAccountState::fromArray($this->states[$account]) : null;
    }

    public function save(
        string $account,
        PaperAccountState $state
    ): void {
        // Through its plain form, as a database would keep it.
        $this->states[$account] = $state->toArray();
    }
}

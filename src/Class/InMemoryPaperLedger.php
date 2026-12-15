<?php

namespace Wexample\SymfonyRemoteMarketBroker\Class;

use Symfony\Contracts\Service\ResetInterface;
use Wexample\SymfonyRemoteMarketBroker\Interface\PaperLedgerInterface;

/**
 * Paper accounts kept in memory: tests, demos, and the default until an app
 * stores them. For a command, the life of its run; for a page, the request
 * only — a worker serves the next visitor with none of the last one's accounts.
 */
class InMemoryPaperLedger implements PaperLedgerInterface, ResetInterface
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

    public function reset(): void
    {
        $this->states = [];
    }
}

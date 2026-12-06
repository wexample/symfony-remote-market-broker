<?php

namespace Wexample\SymfonyRemoteMarketBroker\Interface;

use Wexample\SymfonyRemoteMarketBroker\Class\PaperAccountState;

/**
 * Where paper accounts are kept from one request to the next: the app's
 * database, a file, memory for a test. A state goes through `toArray()` and
 * `fromArray()`: plain data, stored as the app likes.
 */
interface PaperLedgerInterface
{
    /** The account's state as last saved, or null for one never opened. */
    public function load(string $account): ?PaperAccountState;

    public function save(
        string $account,
        PaperAccountState $state
    ): void;
}

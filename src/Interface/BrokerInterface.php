<?php

namespace Wexample\SymfonyRemoteMarketBroker\Interface;

use Wexample\SymfonyRemote\Interface\CapabilityProviderInterface;

/**
 * A trading account held at a broker or an exchange. What it offers is said
 * by the capabilities it implements — its balance, its positions, its fills —:
 * one whose key only reads the balance is an AccountBalanceReaderInterface and
 * nothing else. A broker is also a RemoteInterface (symfony-remote), so its
 * connection is checked with the app's other remotes.
 */
interface BrokerInterface extends CapabilityProviderInterface
{
    /**
     * Unique among the app's brokers — `hyperliquid`, `ibkr` —: what the
     * registry finds it by, and what a history of its readings is kept under.
     */
    public function getName(): string;
}

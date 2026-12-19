<?php

namespace Wexample\SymfonyRemoteMarketBroker\Service;

use Wexample\SymfonyRemote\Class\AbstractCapabilityRegistry;
use Wexample\SymfonyRemoteMarketBroker\Interface\AccountBalanceReaderInterface;
use Wexample\SymfonyRemoteMarketBroker\Interface\BalanceHistoryReaderInterface;
use Wexample\SymfonyRemoteMarketBroker\Interface\BrokerInterface;
use Wexample\SymfonyRemoteMarketBroker\Interface\FeeReaderInterface;
use Wexample\SymfonyRemoteMarketBroker\Interface\FillReaderInterface;
use Wexample\SymfonyRemoteMarketBroker\Interface\MarketListReaderInterface;
use Wexample\SymfonyRemoteMarketBroker\Interface\PositionReaderInterface;
use Wexample\SymfonyRemoteMarketBroker\Interface\PriceReaderInterface;

/**
 * Every broker account the application has, found by name and capability: a
 * portfolio's history reads `getBalanceReaders()`, whatever the brokers are.
 *
 * @extends AbstractCapabilityRegistry<BrokerInterface>
 */
class BrokerRegistry extends AbstractCapabilityRegistry
{
    /**
     * @param iterable<BrokerInterface> $brokers
     */
    public function __construct(iterable $brokers = [])
    {
        parent::__construct($brokers);
    }

    /**
     * @return array<string, BrokerInterface> by name
     */
    public function getBrokers(): array
    {
        return $this->all(BrokerInterface::class);
    }

    public function getBalanceReader(string $name): AccountBalanceReaderInterface
    {
        return $this->get($name, AccountBalanceReaderInterface::class);
    }

    /**
     * @return array<string, AccountBalanceReaderInterface> by name
     */
    public function getBalanceReaders(): array
    {
        return $this->all(AccountBalanceReaderInterface::class);
    }

    public function getBalanceHistoryReader(string $name): BalanceHistoryReaderInterface
    {
        return $this->get($name, BalanceHistoryReaderInterface::class);
    }

    /**
     * @return array<string, BalanceHistoryReaderInterface> by name
     */
    public function getBalanceHistoryReaders(): array
    {
        return $this->all(BalanceHistoryReaderInterface::class);
    }

    public function getPositionReader(string $name): PositionReaderInterface
    {
        return $this->get($name, PositionReaderInterface::class);
    }

    /**
     * @return array<string, PositionReaderInterface> by name
     */
    public function getPositionReaders(): array
    {
        return $this->all(PositionReaderInterface::class);
    }

    public function getFillReader(string $name): FillReaderInterface
    {
        return $this->get($name, FillReaderInterface::class);
    }

    /**
     * @return array<string, FillReaderInterface> by name
     */
    public function getFillReaders(): array
    {
        return $this->all(FillReaderInterface::class);
    }

    public function getFeeReader(string $name): FeeReaderInterface
    {
        return $this->get($name, FeeReaderInterface::class);
    }

    /**
     * @return array<string, FeeReaderInterface> by name
     */
    public function getFeeReaders(): array
    {
        return $this->all(FeeReaderInterface::class);
    }

    public function getPriceReader(string $name): PriceReaderInterface
    {
        return $this->get($name, PriceReaderInterface::class);
    }

    /**
     * @return array<string, PriceReaderInterface> by name
     */
    public function getPriceReaders(): array
    {
        return $this->all(PriceReaderInterface::class);
    }

    public function getMarketListReader(string $name): MarketListReaderInterface
    {
        return $this->get($name, MarketListReaderInterface::class);
    }

    /**
     * @return array<string, MarketListReaderInterface> by name
     */
    public function getMarketListReaders(): array
    {
        return $this->all(MarketListReaderInterface::class);
    }

    protected function getProviderLabel(): string
    {
        return 'broker';
    }
}

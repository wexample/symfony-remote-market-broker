<?php

namespace Wexample\SymfonyRemoteMarketBroker\Tests\Unit;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use Wexample\SymfonyRemoteMarketBroker\Class\AccountBalance;
use Wexample\SymfonyRemoteMarketBroker\Class\FakeBroker;
use Wexample\SymfonyRemoteMarketBroker\Interface\AccountBalanceReaderInterface;
use Wexample\SymfonyRemoteMarketBroker\Interface\FillReaderInterface;
use Wexample\SymfonyRemoteMarketBroker\Service\BrokerRegistry;

class BrokerRegistryTest extends TestCase
{
    public function testCapabilitiesAreFoundSeparately(): void
    {
        $balanceOnly = new class () implements AccountBalanceReaderInterface {
            public function getName(): string
            {
                return 'bank';
            }

            public function readBalance(): AccountBalance
            {
                return new AccountBalance('250.5', 'EUR');
            }
        };

        $registry = new BrokerRegistry([new FakeBroker('hyperliquid'), $balanceOnly]);

        $this->assertSame(['hyperliquid', 'bank'], array_keys($registry->getBrokers()));
        $this->assertSame(['hyperliquid', 'bank'], array_keys($registry->getBalanceReaders()));
        $this->assertSame(['hyperliquid'], array_keys($registry->getFillReaders()));
        $this->assertSame(['hyperliquid'], array_keys($registry->getBalanceHistoryReaders()));
        $this->assertSame('250.5', $registry->getBalanceReader('bank')->readBalance()->equity);
        $this->assertTrue($registry->has('bank'));
        $this->assertFalse($registry->has('bank', FillReaderInterface::class));

        $this->expectException(InvalidArgumentException::class);
        $registry->getPositionReader('bank');
    }

    public function testAnEmptyRegistryHasNoBroker(): void
    {
        $registry = new BrokerRegistry();

        $this->assertSame([], $registry->getBrokers());
        $this->assertFalse($registry->has('hyperliquid'));
    }
}

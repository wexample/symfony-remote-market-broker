<?php

namespace Wexample\SymfonyRemoteMarketBroker\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Wexample\SymfonyRemoteMarketBroker\Class\FakeBroker;
use Wexample\SymfonyRemoteMarketBroker\DependencyInjection\WexampleSymfonyRemoteMarketBrokerExtension;
use Wexample\SymfonyRemoteMarketBroker\Service\BrokerRegistry;

class ExtensionTest extends TestCase
{
    public function testAServiceImplementingACapabilityJoinsTheRegistry(): void
    {
        $container = new ContainerBuilder();
        (new WexampleSymfonyRemoteMarketBrokerExtension())->load([], $container);
        $container->register('broker.fake', FakeBroker::class)->setAutoconfigured(true);
        $container->compile();

        $registry = $container->get(BrokerRegistry::class);

        $this->assertSame(['fake'], array_keys($registry->getBalanceReaders()));
    }
}

<?php

namespace Wexample\SymfonyRemoteMarketBroker\DependencyInjection;

use Symfony\Component\DependencyInjection\ContainerBuilder;
use Wexample\SymfonyHelpers\DependencyInjection\AbstractWexampleSymfonyExtension;
use Wexample\SymfonyRemoteMarketBroker\Interface\BrokerInterface;

class WexampleSymfonyRemoteMarketBrokerExtension extends AbstractWexampleSymfonyExtension
{
    public const string TAG_BROKER = 'wexample_symfony_remote_market_broker.broker';

    public function load(
        array $configs,
        ContainerBuilder $container
    ): void {
        // Implementing any capability is enough to be a broker.
        $container
            ->registerForAutoconfiguration(BrokerInterface::class)
            ->addTag(self::TAG_BROKER);

        $this->loadConfig(
            __DIR__,
            $container
        );
    }
}

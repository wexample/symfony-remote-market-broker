<?php

namespace Wexample\SymfonyRemoteMarketBroker\Exception;

use Wexample\PhpRemote\Interface\RemoteNotConfiguredExceptionInterface;

/**
 * A broker asked for what its missing credentials would give: not an outage,
 * a configuration left empty — an app reading every broker passes over it, as
 * php-remote's guard does, without reporting anything.
 */
class BrokerNotConfiguredException extends BrokerException implements RemoteNotConfiguredExceptionInterface
{
}

<?php

namespace Wexample\SymfonyRemoteMarketBroker\Exception;

/**
 * A broker asked for what its missing credentials would give: not an outage,
 * a configuration left empty — an app reading every broker passes over it.
 */
class BrokerNotConfiguredException extends BrokerException
{
}

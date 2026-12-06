<?php

namespace Wexample\SymfonyRemoteMarketBroker\Exception;

/**
 * A broker refused or failed a call, or answered what cannot be read. The
 * message is safe to log, not to show.
 */
class BrokerException extends \RuntimeException
{
}

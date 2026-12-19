<?php

namespace Wexample\SymfonyRemoteMarketBroker\Exception;

/**
 * A broker refused or failed a call, or answered what cannot be read. The
 * message is safe to log, not to show.
 *
 * The family's own, not php-remote's RemoteException: it is raised alike by a
 * broker that is no remote — a fake one, a paper account, the app's own
 * references —, which has no key among the remotes to carry.
 */
class BrokerException extends \RuntimeException
{
}

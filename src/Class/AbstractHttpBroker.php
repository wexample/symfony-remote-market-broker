<?php

namespace Wexample\SymfonyRemoteMarketBroker\Class;

use RuntimeException;
use Symfony\Contracts\HttpClient\ResponseInterface;
use Throwable;
use Wexample\PhpRemote\Class\RemoteCall;
use Wexample\SymfonyRemote\Class\AbstractHttpRemote;
use Wexample\SymfonyRemoteMarketBroker\Exception\BrokerException;
use Wexample\SymfonyRemoteMarketBroker\Exception\BrokerNotConfiguredException;
use Wexample\SymfonyRemoteMarketBroker\Interface\BrokerInterface;

/**
 * A broker asked over HTTP, as a remote of the app: what an account's reader
 * shares with the next one — the family's exceptions for a call that fails
 * and for a key left empty, and how a server out of reach or refusing is
 * worded. What it offers is still said by the capabilities it implements.
 */
abstract class AbstractHttpBroker extends AbstractHttpRemote implements BrokerInterface
{
    /**
     * What the broker is called in a message: `Kraken`, `Interactive Brokers`.
     */
    abstract protected function getTitle(): string;

    protected function createException(
        string $message,
        ?Throwable $previous = null
    ): RuntimeException {
        return new BrokerException($message, 0, $previous);
    }

    protected function createNotConfiguredException(string $message): RuntimeException
    {
        return new BrokerNotConfiguredException($message);
    }

    /**
     * A broker's refusal is the family's exception: one answering a status that
     * may not last is asked again as the options allow, like any remote.
     */
    protected function isRefusal(RuntimeException $exception): bool
    {
        return $exception instanceof BrokerException;
    }

    protected function describeFailure(
        string $method,
        string $url,
        string $reason
    ): string {
        return sprintf('%s is out of reach: %s', $this->getTitle(), $reason);
    }

    /**
     * The JSON of an answer given with HTTP 200; any other status is a refusal,
     * raised with what the broker said — as a call keeps it: its beginning,
     * without a credential it names.
     *
     * @param string $subject what was asked, as the refusal names it: a path, a kind of query
     *
     * @return array<mixed>
     */
    protected function readAnswer(
        ResponseInterface $response,
        string $subject
    ): array {
        if (200 !== $response->getStatusCode()) {
            throw new BrokerException(sprintf('%s refused %s: HTTP %d %s', $this->getTitle(), $subject, $response->getStatusCode(), RemoteCall::redact($response->getContent(false), $this->getSecrets())));
        }

        return $response->toArray();
    }
}

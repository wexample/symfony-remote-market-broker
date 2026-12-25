<?php

namespace Wexample\SymfonyRemoteMarketBroker\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;
use Symfony\Contracts\HttpClient\ResponseInterface;
use Wexample\PhpRemote\Class\RemoteCall;
use Wexample\PhpRemote\Class\RemoteStatus;
use Wexample\SymfonyRemoteMarketBroker\Class\AbstractHttpBroker;
use Wexample\SymfonyRemoteMarketBroker\Exception\BrokerException;

class AbstractHttpBrokerTest extends TestCase
{
    public function testARefusalSaysWhatTheBrokerAnsweredWithoutTheKeyItNamesNorAWholePage(): void
    {
        $broker = $this->broker([
            new MockResponse('{"msg": "Invalid key s3cr3t-k3y-1234"}', ['http_code' => 401]),
            new MockResponse('<html>'.str_repeat('Under maintenance. ', 1000).'</html>', ['http_code' => 503]),
        ]);

        try {
            $broker->readAccount();
            $this->fail('No exception.');
        } catch (BrokerException $exception) {
            $this->assertSame('Demo refused /account: HTTP 401 {"msg": "Invalid key [redacted]"}', $exception->getMessage());
        }

        try {
            $broker->readAccount();
            $this->fail('No exception.');
        } catch (BrokerException $exception) {
            $this->assertStringStartsWith('Demo refused /account: HTTP 503 <html>Under maintenance. ', $exception->getMessage());
            $this->assertSame(strlen('Demo refused /account: HTTP 503 ') + RemoteCall::TEXT_LENGTH, strlen($exception->getMessage()));
        }
    }

    /**
     * @param list<MockResponse> $responses
     */
    private function broker(array $responses): AbstractHttpBroker
    {
        return new class (new MockHttpClient($responses)) extends AbstractHttpBroker {
            public function getName(): string
            {
                return 'demo';
            }

            public function getKey(): string
            {
                return 'market_broker_demo';
            }

            public function getLabel(): string
            {
                return 'Demo account';
            }

            /**
             * @return array<mixed>
             */
            public function readAccount(): array
            {
                return $this->request('GET', 'https://demo.test/account', [], fn (ResponseInterface $response): array => $this->readAnswer($response, '/account'));
            }

            protected function getTitle(): string
            {
                return 'Demo';
            }

            protected function getSecrets(): array
            {
                return ['s3cr3t-k3y-1234'];
            }

            protected function probe(): RemoteStatus
            {
                return RemoteStatus::up();
            }
        };
    }
}

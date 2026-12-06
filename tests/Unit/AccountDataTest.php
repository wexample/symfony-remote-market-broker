<?php

namespace Wexample\SymfonyRemoteMarketBroker\Tests\Unit;

use DateTimeImmutable;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Wexample\SymfonyRemoteMarketBroker\Class\AccountBalance;
use Wexample\SymfonyRemoteMarketBroker\Class\AccountFill;
use Wexample\SymfonyRemoteMarketBroker\Class\AccountPosition;
use Wexample\SymfonyRemoteMarketBroker\Enum\FillSide;
use Wexample\SymfonyRemoteMarketBroker\Enum\PositionSide;

class AccountDataTest extends TestCase
{
    public function testDecimalTextIsKeptAsSent(): void
    {
        $balance = new AccountBalance('213.87279000', 'USDC', '-0.5');

        $this->assertSame('213.87279000', $balance->equity);
        $this->assertSame('-0.5', $balance->available);
    }

    public function testARebateIsANegativeFee(): void
    {
        $fill = new AccountFill('a', 'ETH', FillSide::Sell, '0.1', '3000', '-0.0045', 'USDC', new DateTimeImmutable(), realizedPnl: '-1.25');

        $this->assertSame('-0.0045', $fill->fee);
        $this->assertSame('-1.25', $fill->realizedPnl);
    }

    /**
     * @return iterable<string, array{0: callable(): object}>
     */
    public static function refused(): iterable
    {
        yield 'equity in exponent' => [static fn (): object => new AccountBalance('1e3', 'USD')];
        yield 'equity padded' => [static fn (): object => new AccountBalance(' 12', 'USD')];
        yield 'empty available' => [static fn (): object => new AccountBalance('12', 'USD', '')];
        yield 'zero quantity' => [static fn (): object => new AccountPosition('BTC', PositionSide::Long, '0.000', 'USDC')];
        yield 'negative quantity' => [static fn (): object => new AccountPosition('BTC', PositionSide::Long, '-1', 'USDC')];
        yield 'zero price' => [static fn (): object => new AccountFill('a', 'BTC', FillSide::Buy, '1', '0', '0', 'USDC', new DateTimeImmutable())];
    }

    #[DataProvider('refused')]
    public function testWhatIsNotADecimalOrNotAboveZeroIsRefused(callable $build): void
    {
        $this->expectException(InvalidArgumentException::class);
        $build();
    }
}

<?php

namespace Wexample\SymfonyRemoteMarketBroker\Tests\Unit;

use DateTimeImmutable;
use PHPUnit\Framework\TestCase;
use Wexample\SymfonyRemoteMarketBroker\Class\AccountFill;
use Wexample\SymfonyRemoteMarketBroker\Class\AccountPosition;
use Wexample\SymfonyRemoteMarketBroker\Class\FakeBroker;
use Wexample\SymfonyRemoteMarketBroker\Enum\FillSide;
use Wexample\SymfonyRemoteMarketBroker\Enum\PositionSide;
use Wexample\SymfonyRemoteMarketBroker\Exception\BrokerException;

class FakeBrokerTest extends TestCase
{
    public function testFillsAreReadWithinTheSpanOldestFirst(): void
    {
        $broker = new FakeBroker();
        $broker->fills = [
            $this->fill('3', '2026-12-03'),
            $this->fill('1', '2026-12-01'),
            $this->fill('2', '2026-12-02'),
        ];

        $read = $broker->readFills(new DateTimeImmutable('2026-12-02'), new DateTimeImmutable('2026-12-03'));

        $this->assertSame(['2', '3'], array_map(static fn (AccountFill $fill): string => $fill->externalId, [...$read]));
        $this->assertCount(3, [...$broker->readFills(new DateTimeImmutable('2026-01-01'))]);
    }

    public function testTheHistoryIsReadSinceADateOldestFirst(): void
    {
        $broker = new FakeBroker();
        $broker->history = [
            new \Wexample\SymfonyRemoteMarketBroker\Class\AccountBalance('12', 'USD', null, new DateTimeImmutable('2026-12-03')),
            new \Wexample\SymfonyRemoteMarketBroker\Class\AccountBalance('10', 'USD', null, new DateTimeImmutable('2026-12-01')),
            new \Wexample\SymfonyRemoteMarketBroker\Class\AccountBalance('11', 'USD', null, new DateTimeImmutable('2026-12-02')),
        ];

        $read = [...$broker->readBalanceHistory(new DateTimeImmutable('2026-12-02'))];

        $this->assertSame(['11', '12'], array_map(static fn ($point): string => $point->equity, $read));
    }

    public function testPositionsAreReadAsSet(): void
    {
        $broker = new FakeBroker();
        $broker->positions = [new AccountPosition('BTC', PositionSide::Short, '0.002', 'USDC', '91000', '90500', '1.0')];

        $position = [...$broker->readPositions()][0];

        $this->assertSame(PositionSide::Short, $position->side);
        $this->assertSame('0.002', $position->quantity);
    }

    public function testAnUnreachableBrokerThrowsOnEveryReading(): void
    {
        $broker = new FakeBroker();
        $broker->unreachable = 'Connection refused';

        $this->expectException(BrokerException::class);
        $this->expectExceptionMessage('Connection refused');
        $broker->readBalance();
    }

    private function fill(string $id, string $date): AccountFill
    {
        return new AccountFill($id, 'BTC', FillSide::Buy, '0.001', '90000', '0.0405', 'USDC', new DateTimeImmutable($date));
    }
}

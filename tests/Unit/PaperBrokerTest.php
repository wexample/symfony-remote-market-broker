<?php

namespace Wexample\SymfonyRemoteMarketBroker\Tests\Unit;

use DateTimeImmutable;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use Wexample\SymfonyRemoteMarketBroker\Class\AccountFill;
use Wexample\SymfonyRemoteMarketBroker\Class\BrokerFees;
use Wexample\SymfonyRemoteMarketBroker\Class\FakeBroker;
use Wexample\SymfonyRemoteMarketBroker\Class\InMemoryPaperLedger;
use Wexample\SymfonyRemoteMarketBroker\Class\OrderRequest;
use Wexample\SymfonyRemoteMarketBroker\Class\PaperAccountState;
use Wexample\SymfonyRemoteMarketBroker\Class\PaperBroker;
use Wexample\SymfonyRemoteMarketBroker\Enum\FillSide;
use Wexample\SymfonyRemoteMarketBroker\Enum\MarketKind;
use Wexample\SymfonyRemoteMarketBroker\Enum\PositionSide;
use Wexample\SymfonyRemoteMarketBroker\Exception\BrokerException;
use Wexample\SymfonyRemoteMarketBroker\Interface\AccountBalanceReaderInterface;
use Wexample\SymfonyRemoteMarketBroker\Service\BrokerRegistry;
use Wexample\SymfonyRemoteMarketBroker\Service\PaperBrokerFactory;

class PaperBrokerTest extends TestCase
{
    private FakeBroker $broker;

    private PaperBroker $paper;

    private InMemoryPaperLedger $ledger;

    protected function setUp(): void
    {
        $this->broker = new FakeBroker('hyperliquid');
        $this->broker->prices = ['BTC' => '100000'];
        // 0.05 % a taker's order.
        $this->broker->fees = new BrokerFees(0.0002, 0.0005, 'USD');
        $this->ledger = new InMemoryPaperLedger();
        $this->paper = new PaperBroker($this->broker, $this->broker, $this->ledger, 1000.0);
    }

    public function testABuyIsFilledAtTheBrokersPriceAndChargedItsFee(): void
    {
        $fill = $this->paper->placeOrder(new OrderRequest('BTC', FillSide::Buy, '0.01', MarketKind::Perpetual));

        $this->assertSame(['hyperliquid_paper-1', '100000', '0.5', null], [$fill->externalId, $fill->price, $fill->fee, $fill->realizedPnl]);
        // 1 000 of cash, less the fee; the position is worth what it cost.
        $this->assertSame('999.5', $this->paper->readBalance()->equity);
    }

    public function testTheAccountsWorthFollowsThePriceOfWhatItHolds(): void
    {
        $this->paper->placeOrder(new OrderRequest('BTC', FillSide::Buy, '0.01'));
        $this->broker->prices['BTC'] = '110000';

        $position = [...$this->paper->readPositions()][0];

        $this->assertSame('1099.5', $this->paper->readBalance()->equity);
        $this->assertSame([PositionSide::Long, '0.01', '100000', '100'], [$position->side, $position->quantity, $position->entryPrice, $position->unrealizedPnl]);
    }

    public function testClosingRealizesWhatTheTradeMadeLessBothFees(): void
    {
        $this->paper->placeOrder(new OrderRequest('BTC', FillSide::Buy, '0.01'));
        $this->broker->prices['BTC'] = '110000';

        $fill = $this->paper->placeOrder(new OrderRequest('BTC', FillSide::Sell, '0.01'));

        $this->assertSame('100', $fill->realizedPnl);
        $this->assertSame([], [...$this->paper->readPositions()]);
        // +100 made, less 0.5 then 0.55 of fees.
        $this->assertSame('1098.95', $this->paper->readBalance()->equity);
    }

    public function testAShortGainsAsThePriceFallsAndAnOrderLargerThanItTurnsItOver(): void
    {
        $this->paper->placeOrder(new OrderRequest('BTC', FillSide::Sell, '0.01'));
        $this->broker->prices['BTC'] = '90000';
        $this->assertSame(PositionSide::Short, [...$this->paper->readPositions()][0]->side);

        $fill = $this->paper->placeOrder(new OrderRequest('BTC', FillSide::Buy, '0.03'));
        $position = [...$this->paper->readPositions()][0];

        $this->assertSame('100', $fill->realizedPnl);
        $this->assertSame([PositionSide::Long, '0.02', '90000'], [$position->side, $position->quantity, $position->entryPrice]);
    }

    public function testAddingToAPositionAveragesItsEntry(): void
    {
        $this->paper->placeOrder(new OrderRequest('BTC', FillSide::Buy, '0.01'));
        $this->broker->prices['BTC'] = '110000';
        $this->paper->placeOrder(new OrderRequest('BTC', FillSide::Buy, '0.01'));

        $this->assertSame('105000', [...$this->paper->readPositions()][0]->entryPrice);
    }

    public function testTheAccountIsKeptByItsLedgerFromOneBrokerObjectToTheNext(): void
    {
        $this->paper->placeOrder(new OrderRequest('BTC', FillSide::Buy, '0.01'));

        $again = new PaperBroker($this->broker, $this->broker, $this->ledger, 1000.0);

        $this->assertSame('999.5', $again->readBalance()->equity);
        $this->assertCount(1, [...$again->readFills(new DateTimeImmutable('-1 minute'))]);
    }

    public function testTheLedgerIsLoadedOnceAnOrderAndOnceForTheFillsHoweverManyTheyAre(): void
    {
        $ledger = new class () extends InMemoryPaperLedger {
            public int $loads = 0;

            public function load(string $account): ?PaperAccountState
            {
                ++$this->loads;

                return parent::load($account);
            }
        };
        $paper = new PaperBroker($this->broker, $this->broker, $ledger, 1000.0);

        foreach (['0.01', '0.02', '0.03'] as $quantity) {
            $paper->placeOrder(new OrderRequest('BTC', FillSide::Buy, $quantity));
        }

        // An order reads the account once, to write it back.
        $this->assertSame(3, $ledger->loads);

        $ledger->loads = 0;
        $fills = [...$paper->readFills(new DateTimeImmutable('-1 minute'))];

        // The fills come from one load of the account, not one more for each of them.
        $this->assertSame(1, $ledger->loads);
        $this->assertSame([['0.01', 'USD'], ['0.02', 'USD'], ['0.03', 'USD']], array_map(static fn (AccountFill $fill): array => [$fill->quantity, $fill->feeCurrencyCode], $fills));
    }

    public function testAMinimumFeeAndAFeeAUnitAreCharged(): void
    {
        // A share: 0.0035 each, never under 0.35 an order.
        $this->broker->fees = new BrokerFees(0.0, 0.0, 'USD', 0.0035, 0.35);
        $this->broker->prices['SPY'] = '600';

        $small = $this->paper->placeOrder(new OrderRequest('SPY', FillSide::Buy, '10', MarketKind::Stock));
        $large = $this->paper->placeOrder(new OrderRequest('SPY', FillSide::Buy, '1000', MarketKind::Stock));

        $this->assertSame(['0.35', '3.5'], [$small->fee, $large->fee]);
    }

    public function testAnOrderOnAMarketWithoutPriceIsRefusedAndChangesNothing(): void
    {
        try {
            $this->paper->placeOrder(new OrderRequest('DOGE', FillSide::Buy, '1'));
            $this->fail('No price: the order should have been refused.');
        } catch (BrokerException) {
        }

        $this->assertSame('1000', $this->paper->readBalance()->equity);
    }

    public function testEveryBrokerWithFeesAndPricesHasAPaperAccount(): void
    {
        $balanceOnly = new class () implements AccountBalanceReaderInterface {
            public function getName(): string
            {
                return 'bank';
            }

            public function readBalance(): \Wexample\SymfonyRemoteMarketBroker\Class\AccountBalance
            {
                return new \Wexample\SymfonyRemoteMarketBroker\Class\AccountBalance('1', 'EUR');
            }
        };
        $factory = new PaperBrokerFactory(new BrokerRegistry([$this->broker, $balanceOnly]), $this->ledger, 500.0);

        $this->assertSame(['hyperliquid_paper'], array_keys($factory->all()));
        $this->assertSame('500', $factory->paperOf('hyperliquid')->readBalance()->equity);

        $this->expectException(InvalidArgumentException::class);
        $factory->paperOf('bank');
    }
}

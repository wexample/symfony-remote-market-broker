## Brokers

Implementing any capability interface registers a service in `BrokerRegistry`: `getBalanceReaders()`, `getBalanceReader($name)`, `getBalanceHistoryReaders()`, `getPositionReaders()`, `getFillReaders()`, `has($name, $capability)`.

The capabilities: `AccountBalanceReaderInterface` (its worth now), `BalanceHistoryReaderInterface` (its worth over time, kept by the broker: what fills a history back to before the app read it), `PositionReaderInterface`, `FillReaderInterface`, `PositionModeReaderInterface` (which way this account holds positions — `net` or `hedge` —, for a broker whose accounts may be set either way: its owner's choice there, read with the account's keys rather than declared again in the app). A broker is named by `getName()` — `hyperliquid`, `ibkr` —, unique among the app's.

## What a broker hands back

Provider-neutral, read-only objects:

- `AccountBalance`: `equity` — the whole account, its positions marked at their current price —, `available` when the broker says it, `currencyCode`, `readAt`.
- `AccountPosition`: the broker's `symbol`, its `side` (`PositionSide`), a `quantity` above zero, entry and mark prices, `unrealizedPnl`, `leverage`.
- `AccountFill`: the broker's `externalId` — the same from one reading to the next —, `side` (`FillSide`), quantity, price, `fee` (negative for a rebate), `realizedPnl`, `dateExecuted`.

Amounts, prices and quantities are the decimal text the broker sends (`DecimalHelper`): a float would round a crypto account at its eighth decimal. A value that is not a plain decimal is refused at construction.

A broker that refused or answered what cannot be read throws `BrokerException`. One asked for what its missing credentials would give throws `BrokerNotConfiguredException`, a `BrokerException` an app reading every broker passes over — as php-remote's `RemoteGuard` does, without reporting anything.

`BrokerException` is the family's own rather than php-remote's `RemoteException`: a broker that is no remote — `FakeBroker`, a paper account, an app's own references — raises it alike, and has no key among the remotes to carry.

A broker asked over HTTP extends `AbstractHttpBroker`, itself symfony-remote's `AbstractHttpRemote`: its requests, its status asked once, its `options`, and how a server out of reach or refusing is worded are shared; it names its `KEY` among the app's remotes (`market_broker_<name>`) and its title.

`FakeBroker` offers every capability in memory, for tests and demos: set its `balance`, `history`, `positions` and `fills`, or make it `unreachable`.

## Where a share is quoted

A broker trades a share around the clock; the share's own exchange opens and closes. `StockExchangeReaderInterface::readStockExchange($symbol)` gives the `StockExchange` one of its markets follows — a case by city, its value the exchange's code in ISO 10383 (`StockExchange::Seoul`, `XKRX`) —, null when the broker names none. Each broker writes an exchange its own way — `TSE` is Tokyo at one, Toronto at another —: the client reads its broker's words, and raises a `BrokerException` on a name it does not know rather than leave it out.

## Fees and prices

`FeeReaderInterface::readFees(MarketKind $kind)` gives a broker's `BrokerFees` on one kind of market (`MarketKind`: spot, perpetual, future, stock, forex, cfd): a maker and a taker rate, an amount a unit traded, a minimum an order — the account's own tier where the broker's API says it, its published schedule otherwise. `PriceReaderInterface::readPrice($symbol)` gives the last price of one of its markets; an app may register one of its own under a broker's name, for a broker whose prices cannot be read from here.

## Paper accounts

Every broker whose fees and prices are readable has a simulated account, with nothing to declare: `PaperBrokerFactory::paperOf('hyperliquid')` gives `hyperliquid_paper`, `all()` every one of them. A `PaperBroker` is an `OrderGatewayInterface` — `placeOrder(new OrderRequest('BTC', FillSide::Buy, '0.01', MarketKind::Perpetual))` — and is read as any account: balance, positions, fills.

An order is never sent to the broker: it is filled here, at once, at the price the broker's market shows and charged the broker's taker fee. The account holds its cash — its starting cash, plus what its closed trades made, less the fees — and positions marked at the current price; a position may be sold short, and none is refused for lack of margin. Its amounts are floats written back as decimal text.

Accounts are kept by a `PaperLedgerInterface` — in memory by default (`InMemoryPaperLedger`): an app aliases the interface to a ledger storing `PaperAccountState::toArray()` where it likes.

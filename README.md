# symfony-remote-market-broker

Version: 2.1.0

Market broker contracts: read an account's balance, its open positions and its fills, whatever the broker

## Table of Contents

- [Introduction](#introduction)

`symfony-remote-market-broker` holds the contracts of a trading account at a broker or an exchange, split by capability: reading what the account is worth (`AccountBalanceReaderInterface`), its open positions (`PositionReaderInterface`), its executions (`FillReaderInterface`). A broker implements what its key allows in its own `symfony-remote-market-broker-<broker>` package — Hyperliquid, Alpaca, Interactive Brokers —, and is a remote of `symfony-remote` beside, so its connection is checked with the others. An application uses the contracts and never a broker: a portfolio's history reads every balance reader, whatever they are.

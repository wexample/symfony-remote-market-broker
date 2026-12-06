<?php

namespace Wexample\SymfonyRemoteMarketBroker\Service;

use InvalidArgumentException;
use Wexample\SymfonyRemoteMarketBroker\Class\PaperBroker;
use Wexample\SymfonyRemoteMarketBroker\Interface\FeeReaderInterface;
use Wexample\SymfonyRemoteMarketBroker\Interface\PaperLedgerInterface;
use Wexample\SymfonyRemoteMarketBroker\Interface\PriceReaderInterface;

/**
 * The paper account of a broker: every broker whose fees and prices can be
 * read has one, with nothing to declare — `hyperliquid` gives
 * `hyperliquid_paper`. Its prices are the broker's own, or those the app
 * registers under the broker's name (`PriceReaderInterface`) for one whose
 * prices cannot be read from here.
 */
class PaperBrokerFactory
{
    public function __construct(
        private readonly BrokerRegistry $brokerRegistry,
        private readonly PaperLedgerInterface $ledger,
        private readonly float $startingCash = 1000.0,
    ) {
    }

    /**
     * @param string $name the broker's, without `_paper`
     *
     * @throws InvalidArgumentException its fees or its prices cannot be read
     */
    public function paperOf(string $name): PaperBroker
    {
        if (! $this->brokerRegistry->has($name, FeeReaderInterface::class) || ! $this->brokerRegistry->has($name, PriceReaderInterface::class)) {
            throw new InvalidArgumentException(sprintf('No paper account for "%s": its fees and its prices must both be readable.', $name));
        }

        return new PaperBroker(
            $this->brokerRegistry->getFeeReader($name),
            $this->brokerRegistry->getPriceReader($name),
            $this->ledger,
            $this->startingCash,
        );
    }

    /**
     * @return array<string, PaperBroker> by paper name, one for each broker that can have one
     */
    public function all(): array
    {
        $papers = [];
        foreach (array_keys($this->brokerRegistry->getFeeReaders()) as $name) {
            if ($this->brokerRegistry->has($name, PriceReaderInterface::class)) {
                $paper = $this->paperOf($name);
                $papers[$paper->getName()] = $paper;
            }
        }

        return $papers;
    }
}

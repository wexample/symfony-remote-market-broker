<?php

namespace Wexample\SymfonyRemoteMarketBroker\Enum;

/**
 * What backs a position held on margin: `cross`, the whole account; `isolated`,
 * the margin set aside for it alone; `cash`, nothing lent — the asset bought
 * outright, which cannot be sold short.
 */
enum MarginMode: string
{
    case Cross = 'cross';
    case Isolated = 'isolated';
    case Cash = 'cash';
}

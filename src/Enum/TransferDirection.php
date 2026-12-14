<?php

namespace Wexample\SymfonyRemoteMarketBroker\Enum;

/** Which way money crossed an account's edge: in — a deposit —, or out — a withdrawal. */
enum TransferDirection: string
{
    case In = 'in';

    case Out = 'out';
}

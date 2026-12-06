<?php

namespace Wexample\SymfonyRemoteMarketBroker\Interface;

use Wexample\SymfonyRemoteMarketBroker\Class\AccountFill;
use Wexample\SymfonyRemoteMarketBroker\Class\OrderRequest;
use Wexample\SymfonyRemoteMarketBroker\Exception\BrokerException;

/**
 * An account orders can be placed on. `PaperBroker` is one, on a simulated
 * account; a broker's own package is one only if it places real orders.
 */
interface OrderGatewayInterface extends BrokerInterface
{
    /**
     * @return AccountFill what the order was filled as
     *
     * @throws BrokerException refused, or not filled
     */
    public function placeOrder(OrderRequest $request): AccountFill;
}

<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Glue\SalesOrdersBackendApi\Dependency\Facade;

use Generated\Shared\Transfer\OrderListTransfer;

interface SalesOrdersBackendApiToSalesFacadeInterface
{
    public function searchOrders(OrderListTransfer $orderListTransfer): OrderListTransfer;
}

<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\SalesInvoice\Business\Renderer;

use Generated\Shared\Transfer\OrderInvoiceTransfer;
use Generated\Shared\Transfer\OrderTransfer;

interface OrderInvoiceRendererInterface
{
    public function renderOrderInvoice(OrderInvoiceTransfer $orderInvoiceTransfer, OrderTransfer $orderTransfer): string;
}

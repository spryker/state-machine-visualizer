<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\SalesReturn\Persistence;

use Generated\Shared\Transfer\ItemTransfer;
use Generated\Shared\Transfer\ReturnItemTransfer;
use Generated\Shared\Transfer\ReturnTransfer;

interface SalesReturnEntityManagerInterface
{
    public function updateOrderItem(ItemTransfer $itemTransfer): ItemTransfer;

    public function createReturn(ReturnTransfer $returnTransfer): ReturnTransfer;

    public function createReturnItem(ReturnItemTransfer $returnItemTransfer): ReturnItemTransfer;
}

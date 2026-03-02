<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\SalesOms\Business\OrderItem;

use Generated\Shared\Transfer\ItemTransfer;
use Generated\Shared\Transfer\SpySalesOrderItemEntityTransfer;

class OrderItemExpander implements OrderItemExpanderInterface
{
    public function expandOrderItemWithReference(
        SpySalesOrderItemEntityTransfer $salesOrderItemEntityTransfer,
        ItemTransfer $itemTransfer
    ): SpySalesOrderItemEntityTransfer {
        $salesOrderItemEntityTransfer->setOrderItemReference(
            $this->generateOrderItemReference($salesOrderItemEntityTransfer),
        );

        return $salesOrderItemEntityTransfer;
    }

    protected function generateOrderItemReference(SpySalesOrderItemEntityTransfer $salesOrderItemEntityTransfer): string
    {
        return md5(uniqid($this->getUniqueKeyFromEntity($salesOrderItemEntityTransfer)));
    }

    protected function getUniqueKeyFromEntity(SpySalesOrderItemEntityTransfer $salesOrderItemEntityTransfer): string
    {
        return implode(
            '-',
            array_filter(
                $salesOrderItemEntityTransfer->toArray(false),
                function ($elements) {
                    return is_int($elements) || is_string($elements);
                },
            ),
        );
    }
}

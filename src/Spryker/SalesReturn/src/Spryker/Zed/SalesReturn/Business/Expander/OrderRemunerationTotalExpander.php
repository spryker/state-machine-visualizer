<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\SalesReturn\Business\Expander;

use Generated\Shared\Transfer\OrderTransfer;
use Generated\Shared\Transfer\TotalsTransfer;

class OrderRemunerationTotalExpander implements OrderRemunerationTotalExpanderInterface
{
    public function expandOrderTotalsWithRemunerationTotal(OrderTransfer $orderTransfer): OrderTransfer
    {
        if (!$orderTransfer->getTotals()) {
            $orderTransfer->setTotals(new TotalsTransfer());
        }

        $remunerationTotal = $this->calculateItemRemunerationTotal($orderTransfer);

        $orderTransfer->getTotals()
            ->setRemunerationTotal($remunerationTotal);

        return $orderTransfer;
    }

    protected function calculateItemRemunerationTotal(OrderTransfer $orderTransfer): int
    {
        $remunerationTotal = 0;

        foreach ($orderTransfer->getItems() as $itemTransfer) {
            $remunerationTotal += $itemTransfer->getRemunerationAmount();
        }

        return $remunerationTotal;
    }
}

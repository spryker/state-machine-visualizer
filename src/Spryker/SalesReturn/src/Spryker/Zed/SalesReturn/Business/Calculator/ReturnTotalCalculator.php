<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\SalesReturn\Business\Calculator;

use Generated\Shared\Transfer\ReturnTotalsTransfer;
use Generated\Shared\Transfer\ReturnTransfer;

class ReturnTotalCalculator implements ReturnTotalCalculatorInterface
{
    public function calculateReturnTotals(ReturnTransfer $returnTransfer): ReturnTotalsTransfer
    {
        return (new ReturnTotalsTransfer())
            ->setRemunerationTotal($this->calculateItemRemunerationTotal($returnTransfer))
            ->setRefundTotal($this->calculateItemCanceledTotal($returnTransfer));
    }

    protected function calculateItemRemunerationTotal(ReturnTransfer $returnTransfer): int
    {
        $remunerationTotal = 0;

        foreach ($returnTransfer->getReturnItems() as $returnItemTransfer) {
            $remunerationTotal += $returnItemTransfer->getOrderItem()->getRemunerationAmount();
        }

        return $remunerationTotal;
    }

    protected function calculateItemCanceledTotal(ReturnTransfer $returnTransfer): int
    {
        $canceledTotal = 0;

        foreach ($returnTransfer->getReturnItems() as $returnItemTransfer) {
            $canceledTotal += $returnItemTransfer->getOrderItem()->getCanceledAmount();
        }

        return $canceledTotal;
    }
}

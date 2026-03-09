<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\SalesOrderAmendmentOms\Business\Validator;

use Generated\Shared\Transfer\OrderTransfer;
use Spryker\Zed\SalesOrderAmendmentOms\Dependency\Facade\SalesOrderAmendmentOmsToOmsFacadeInterface;
use Spryker\Zed\SalesOrderAmendmentOms\SalesOrderAmendmentOmsConfig;

class OrderValidator implements OrderValidatorInterface
{
    public function __construct(
        protected SalesOrderAmendmentOmsConfig $salesOrderAmendmentOmsConfig,
        protected SalesOrderAmendmentOmsToOmsFacadeInterface $omsFacade
    ) {
    }

    public function validateIsOrderAmendable(string $orderReference): bool
    {
        return $this->areOrderItemsSatisfiedByFlag(
            $orderReference,
            $this->salesOrderAmendmentOmsConfig->getAmendableOmsFlag(),
        );
    }

    public function validateIsOrderBeingAmended(string $orderReference): bool
    {
        return $this->areOrderItemsSatisfiedByFlag(
            $orderReference,
            $this->salesOrderAmendmentOmsConfig->getAmendmentInProgressOmsFlag(),
        );
    }

    protected function areOrderItemsSatisfiedByFlag(string $orderReference, string $flag): bool
    {
        $orderTransfer = (new OrderTransfer())->setOrderReference($orderReference);

        return $this->omsFacade->areOrderItemsSatisfiedByFlag($orderTransfer, $flag);
    }
}

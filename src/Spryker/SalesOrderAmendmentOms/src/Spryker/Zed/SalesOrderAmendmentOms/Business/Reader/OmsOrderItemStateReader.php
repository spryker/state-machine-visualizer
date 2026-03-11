<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\SalesOrderAmendmentOms\Business\Reader;

use Generated\Shared\Transfer\OmsOrderItemStateTransfer;
use Generated\Shared\Transfer\QuoteTransfer;
use Generated\Shared\Transfer\SaveOrderTransfer;
use Spryker\Zed\SalesOrderAmendmentOms\Dependency\Facade\SalesOrderAmendmentOmsToOmsFacadeInterface;
use Spryker\Zed\SalesOrderAmendmentOms\SalesOrderAmendmentOmsConfig;

class OmsOrderItemStateReader implements OmsOrderItemStateReaderInterface
{
    public function __construct(
        protected SalesOrderAmendmentOmsToOmsFacadeInterface $omsFacade,
        protected SalesOrderAmendmentOmsConfig $salesOrderAmendmentOmsConfig
    ) {
    }

    public function getInitialItemState(
        QuoteTransfer $quoteTransfer,
        SaveOrderTransfer $saveOrderTransfer
    ): OmsOrderItemStateTransfer {
        if ($quoteTransfer->getDefaultOmsOrderItemState()) {
            return $this->omsFacade->getOmsOrderItemState($quoteTransfer->getDefaultOmsOrderItemStateOrFail());
        }

        return $this->omsFacade->getOmsOrderItemState(
            $this->salesOrderAmendmentOmsConfig->getOrderAmendmentOrderItemInitialState(),
        );
    }
}

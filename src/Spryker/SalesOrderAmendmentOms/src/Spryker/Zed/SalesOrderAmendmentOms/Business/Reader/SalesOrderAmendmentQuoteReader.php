<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\SalesOrderAmendmentOms\Business\Reader;

use Generated\Shared\Transfer\SalesOrderAmendmentQuoteConditionsTransfer;
use Generated\Shared\Transfer\SalesOrderAmendmentQuoteCriteriaTransfer;
use Generated\Shared\Transfer\SalesOrderAmendmentQuoteTransfer;
use Spryker\Zed\SalesOrderAmendmentOms\Dependency\Facade\SalesOrderAmendmentOmsToSalesOrderAmendmentFacadeInterface;

class SalesOrderAmendmentQuoteReader implements SalesOrderAmendmentQuoteReaderInterface
{
    public function __construct(
        protected SalesOrderAmendmentOmsToSalesOrderAmendmentFacadeInterface $salesOrderAmendmentFacade
    ) {
    }

    public function findSalesOrderAmendmentQuoteByOrderReference(
        string $orderReference,
        bool $withExpanderPlugins = false
    ): ?SalesOrderAmendmentQuoteTransfer {
        $salesOrderAmendmentQuoteCollectionTransfer = $this->salesOrderAmendmentFacade->getSalesOrderAmendmentQuoteCollection(
            (new SalesOrderAmendmentQuoteCriteriaTransfer())
                ->setWithExpanderPlugins($withExpanderPlugins)
                ->setSalesOrderAmendmentQuoteConditions(
                    (new SalesOrderAmendmentQuoteConditionsTransfer())->addAmendmentOrderReference(
                        $orderReference,
                    ),
                ),
        );

        return $salesOrderAmendmentQuoteCollectionTransfer->getSalesOrderAmendmentQuotes()
            ->getIterator()
            ->current();
    }
}

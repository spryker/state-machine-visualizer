<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Service\PriceProductSalesOrderAmendment\PriceResolver;

use Generated\Shared\Transfer\QuoteTransfer;
use Spryker\Service\PriceProductSalesOrderAmendment\PriceProductSalesOrderAmendmentConfig;

class OriginalSalesOrderItemPriceResolver implements OriginalSalesOrderItemPriceResolverInterface
{
    public function __construct(protected PriceProductSalesOrderAmendmentConfig $priceProductSalesOrderAmendmentConfig)
    {
    }

    public function resolveOriginalSalesOrderItemPrice(
        int $salesOrderItemUnitPrice,
        int $originalSalesOrderItemUnitPrice,
        ?QuoteTransfer $quoteTransfer = null
    ): int {
        if (!$this->priceProductSalesOrderAmendmentConfig->useBestPriceBetweenOriginalAndSalesOrderItemPrice($quoteTransfer)) {
            return $originalSalesOrderItemUnitPrice;
        }

        if ($originalSalesOrderItemUnitPrice < $salesOrderItemUnitPrice) {
            return $originalSalesOrderItemUnitPrice;
        }

        return $salesOrderItemUnitPrice;
    }
}

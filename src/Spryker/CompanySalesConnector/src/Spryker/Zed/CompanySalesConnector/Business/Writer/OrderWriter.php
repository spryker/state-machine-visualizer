<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\CompanySalesConnector\Business\Writer;

use Generated\Shared\Transfer\QuoteTransfer;
use Generated\Shared\Transfer\SaveOrderTransfer;
use Spryker\Zed\CompanySalesConnector\Persistence\CompanySalesConnectorEntityManagerInterface;

class OrderWriter implements OrderWriterInterface
{
    /**
     * @var \Spryker\Zed\CompanySalesConnector\Persistence\CompanySalesConnectorEntityManagerInterface
     */
    protected $companySalesConnectorEntityManager;

    public function __construct(CompanySalesConnectorEntityManagerInterface $companySalesConnectorEntityManager)
    {
        $this->companySalesConnectorEntityManager = $companySalesConnectorEntityManager;
    }

    public function updateOrderCompanyUuid(SaveOrderTransfer $saveOrderTransfer, QuoteTransfer $quoteTransfer): void
    {
        $saveOrderTransfer->requireIdSalesOrder();

        $companyUuid = $this->extractCompanyUuidFromQuote($quoteTransfer);

        if (!$companyUuid) {
            return;
        }

        $this->companySalesConnectorEntityManager->updateOrderCompanyUuid(
            $saveOrderTransfer->getIdSalesOrder(),
            $companyUuid,
        );
    }

    protected function extractCompanyUuidFromQuote(QuoteTransfer $quoteTransfer): ?string
    {
        if (!$quoteTransfer->getCustomer()) {
            return null;
        }

        $companyUserTransfer = $quoteTransfer->getCustomer()->getCompanyUserTransfer();

        if (!$companyUserTransfer || !$companyUserTransfer->getCompany()) {
            return null;
        }

        return $companyUserTransfer->getCompany()->getUuid();
    }
}

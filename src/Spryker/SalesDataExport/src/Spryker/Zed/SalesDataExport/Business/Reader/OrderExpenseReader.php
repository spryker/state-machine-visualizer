<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\SalesDataExport\Business\Reader;

use Generated\Shared\Transfer\DataExportBatchTransfer;
use Generated\Shared\Transfer\DataExportConfigurationTransfer;
use Spryker\Zed\SalesDataExport\Persistence\SalesDataExportRepositoryInterface;

class OrderExpenseReader implements ReaderInterface
{
    /**
     * @var \Spryker\Zed\SalesDataExport\Persistence\SalesDataExportRepositoryInterface
     */
    protected $salesDataExportRepository;

    public function __construct(SalesDataExportRepositoryInterface $salesDataExportRepository)
    {
        $this->salesDataExportRepository = $salesDataExportRepository;
    }

    public function readBatch(DataExportConfigurationTransfer $dataExportConfigurationTransfer, int $offset, int $limit): DataExportBatchTransfer
    {
        return $this->salesDataExportRepository->getOrderExpenseData($dataExportConfigurationTransfer, $offset, $limit);
    }
}

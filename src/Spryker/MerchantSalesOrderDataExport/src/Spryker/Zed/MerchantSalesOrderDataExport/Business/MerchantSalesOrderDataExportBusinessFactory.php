<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Spryker Marketplace License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\MerchantSalesOrderDataExport\Business;

use Spryker\Zed\Kernel\Business\AbstractBusinessFactory;
use Spryker\Zed\MerchantSalesOrderDataExport\Business\Exporter\MerchantSalesOrderDataExporter;
use Spryker\Zed\MerchantSalesOrderDataExport\Business\Exporter\MerchantSalesOrderDataExporterInterface;
use Spryker\Zed\MerchantSalesOrderDataExport\Business\Reader\DataReaderInterface;
use Spryker\Zed\MerchantSalesOrderDataExport\Business\Reader\MerchantOrderDataReader;
use Spryker\Zed\MerchantSalesOrderDataExport\Business\Reader\MerchantOrderExpenseDataReader;
use Spryker\Zed\MerchantSalesOrderDataExport\Business\Reader\MerchantOrderItemDataReader;
use Spryker\Zed\MerchantSalesOrderDataExport\Dependency\Service\MerchantSalesOrderDataExportToDataExportServiceInterface;
use Spryker\Zed\MerchantSalesOrderDataExport\MerchantSalesOrderDataExportDependencyProvider;

/**
 * @method \Spryker\Zed\MerchantSalesOrderDataExport\MerchantSalesOrderDataExportConfig getConfig()
 * @method \Spryker\Zed\MerchantSalesOrderDataExport\Persistence\MerchantSalesOrderDataExportRepositoryInterface getRepository()
 */
class MerchantSalesOrderDataExportBusinessFactory extends AbstractBusinessFactory
{
    public function createMerchantOrderExporter(): MerchantSalesOrderDataExporterInterface
    {
        return new MerchantSalesOrderDataExporter(
            $this->getDataExportService(),
            $this->getConfig(),
            $this->createMerchantOrderDataReader(),
        );
    }

    public function createMerchantOrderItemExporter(): MerchantSalesOrderDataExporterInterface
    {
        return new MerchantSalesOrderDataExporter(
            $this->getDataExportService(),
            $this->getConfig(),
            $this->createMerchantOrderItemDataReader(),
        );
    }

    public function createMerchantOrderExpenseExporter(): MerchantSalesOrderDataExporterInterface
    {
        return new MerchantSalesOrderDataExporter(
            $this->getDataExportService(),
            $this->getConfig(),
            $this->createMerchantOrderExpenseDataReader(),
        );
    }

    public function createMerchantOrderDataReader(): DataReaderInterface
    {
        return new MerchantOrderDataReader($this->getRepository());
    }

    public function createMerchantOrderItemDataReader(): DataReaderInterface
    {
        return new MerchantOrderItemDataReader($this->getRepository());
    }

    public function createMerchantOrderExpenseDataReader(): DataReaderInterface
    {
        return new MerchantOrderExpenseDataReader($this->getRepository());
    }

    public function getDataExportService(): MerchantSalesOrderDataExportToDataExportServiceInterface
    {
        return $this->getProvidedDependency(MerchantSalesOrderDataExportDependencyProvider::SERVICE_DATA_EXPORT);
    }
}

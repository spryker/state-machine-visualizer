<?php

/**
 * This file is part of the Spryker Suite.
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

declare(strict_types = 1);

namespace Pyz\Zed\DataImport\Business;

use Spryker\Zed\DataImport\Business\DataImportFacade as SprykerDataImportFacade;
use Spryker\Zed\DataImport\Business\Model\DataSet\DataSetInterface;

/**
 * @method \Pyz\Zed\DataImport\Business\DataImportBusinessFactory getFactory()
 */
class DataImportFacade extends SprykerDataImportFacade implements DataImportFacadeInterface
{
    public function writeProductAbstractDataSet(DataSetInterface $dataSet): void
    {
        $this->getFactory()->createProductAbstractPropelWriter()->write($dataSet);
    }

    public function writeProductAbstractPdoDataSet(DataSetInterface $dataSet): void
    {
        $this->getFactory()->createProductAbstractBulkPdoWriter()->write($dataSet);
    }

    public function writeProductStockDataSet(DataSetInterface $dataSet): void
    {
        $this->getFactory()->createProductStockPropelWriter()->write($dataSet);
    }

    public function writeProductStockPdoDataSet(DataSetInterface $dataSet): void
    {
        $this->getFactory()->createProductStockBulkPdoWriter()->write($dataSet);
    }

    public function flushProductAbstractDataImporter(): void
    {
        $this->getFactory()->createProductAbstractPropelWriter()->flush();
    }

    public function flushProductAbstractPdoDataImporter(): void
    {
        $this->getFactory()->createProductAbstractBulkPdoWriter()->flush();
    }

    public function writeProductImageDataSet(DataSetInterface $dataSet): void
    {
        $this->getFactory()->createProductImagePropelWriter()->write($dataSet);
    }

    public function writeProductImagePdoDataSet(DataSetInterface $dataSet): void
    {
        $this->getFactory()->createProductImageBulkPdoWriter()->write($dataSet);
    }

    public function flushProductImageDataImporter(): void
    {
        $this->getFactory()->createProductImagePropelWriter()->flush();
    }

    public function flushProductImagePdoDataImporter(): void
    {
        $this->getFactory()->createProductImageBulkPdoWriter()->flush();
    }

    public function writeProductAbstractStoreDataSet(DataSetInterface $dataSet): void
    {
        $this->getFactory()->createProductAbstractStorePropelWriter()->write($dataSet);
    }

    public function writeProductAbstractStorePdoDataSet(DataSetInterface $dataSet): void
    {
        $this->getFactory()->createProductAbstractStoreBulkPdoWriter()->write($dataSet);
    }

    public function flushProductAbstractStoreDataImporter(): void
    {
        $this->getFactory()->createProductAbstractStorePropelWriter()->flush();
    }

    public function flushProductAbstractStorePdoDataImporter(): void
    {
        $this->getFactory()->createProductAbstractStoreBulkPdoWriter()->flush();
    }

    public function writeProductPriceDataSet(DataSetInterface $dataSet): void
    {
        $this->getFactory()->createProductPricePropelWriter()->write($dataSet);
    }

    public function writeProductPricePdoDataSet(DataSetInterface $dataSet): void
    {
        $this->getFactory()->createProductPriceBulkPdoWriter()->write($dataSet);
    }

    public function flushProductPriceDataImporter(): void
    {
        $this->getFactory()->createProductPricePropelWriter()->flush();
    }

    public function flushProductPricePdoDataImporter(): void
    {
        $this->getFactory()->createProductPriceBulkPdoWriter()->flush();
    }

    public function writeProductConcreteDataSet(DataSetInterface $dataSet): void
    {
        $this->getFactory()->createProductConcretePropelWriter()->write($dataSet);
    }

    public function writeProductConcretePdoDataSet(DataSetInterface $dataSet): void
    {
        $this->getFactory()->createProductConcreteBulkPdoWriter()->write($dataSet);
    }

    public function flushProductConcreteDataImporter(): void
    {
        $this->getFactory()->createProductConcretePropelWriter()->flush();
    }

    public function flushProductConcretePdoDataImporter(): void
    {
        $this->getFactory()->createProductConcreteBulkPdoWriter()->flush();
    }

    public function flushProductStockDataImporter(): void
    {
        $this->getFactory()->createProductStockPropelWriter()->flush();
    }

    public function flushProductStockPdoDataImporter(): void
    {
        $this->getFactory()->createProductStockBulkPdoWriter()->flush();
    }

    public function writeCombinedProductPriceDataSet(DataSetInterface $dataSet): void
    {
        $this->getFactory()->createCombinedProductPricePropelDataSetWriter()->write($dataSet);
    }

    public function writeCombinedProductPricePdoDataSet(DataSetInterface $dataSet): void
    {
        $this->getFactory()->createCombinedProductPriceBulkPdoDataSetWriter()->write($dataSet);
    }

    public function flushCombinedProductPriceDataImporter(): void
    {
        $this->getFactory()->createCombinedProductPricePropelDataSetWriter()->flush();
    }

    public function flushCombinedProductPricePdoDataImporter(): void
    {
        $this->getFactory()->createCombinedProductPriceBulkPdoDataSetWriter()->flush();
    }

    public function writeCombinedProductImageDataSet(DataSetInterface $dataSet): void
    {
        $this->getFactory()->createCombinedProductImagePropelDataSetWriter()->write($dataSet);
    }

    public function writeCombinedProductImagePdoDataSet(DataSetInterface $dataSet): void
    {
        $this->getFactory()->createCombinedProductImageBulkPdoDataSetWriter()->write($dataSet);
    }

    public function flushCombinedProductImageDataImporter(): void
    {
        $this->getFactory()->createCombinedProductImagePropelDataSetWriter()->flush();
    }

    public function flushCombinedProductImagePdoDataImporter(): void
    {
        $this->getFactory()->createCombinedProductImageBulkPdoDataSetWriter()->flush();
    }

    public function writeCombinedProductStockDataSet(DataSetInterface $dataSet): void
    {
        $this->getFactory()->createCombinedProductStockPropelDataSetWriter()->write($dataSet);
    }

    public function writeCombinedProductStockPdoDataSet(DataSetInterface $dataSet): void
    {
        $this->getFactory()->createCombinedProductStockBulkPdoDataSetWriter()->write($dataSet);
    }

    public function flushCombinedProductStockDataImporter(): void
    {
        $this->getFactory()->createCombinedProductStockPropelDataSetWriter()->flush();
    }

    public function flushCombinedProductStockPdoDataImporter(): void
    {
        $this->getFactory()->createCombinedProductStockBulkPdoDataSetWriter()->flush();
    }

    public function writeCombinedProductAbstractStoreDataSet(DataSetInterface $dataSet): void
    {
        $this->getFactory()->createCombinedProductAbstractStorePropelDataSetWriter()->write($dataSet);
    }

    public function writeCombinedProductAbstractStorePdoDataSet(DataSetInterface $dataSet): void
    {
        $this->getFactory()->createCombinedProductAbstractStoreBulkPdoDataSetWriter()->write($dataSet);
    }

    public function flushCombinedProductAbstractStoreDataImporter(): void
    {
        $this->getFactory()->createCombinedProductAbstractStorePropelDataSetWriter()->flush();
    }

    public function flushCombinedProductAbstractStorePdoDataImporter(): void
    {
        $this->getFactory()->createCombinedProductAbstractStoreBulkPdoDataSetWriter()->flush();
    }

    public function writeCombinedProductAbstractDataSet(DataSetInterface $dataSet): void
    {
        $this->getFactory()->createCombinedProductAbstractPropelDataSetWriter()->write($dataSet);
    }

    public function writeCombinedProductAbstractPdoDataSet(DataSetInterface $dataSet): void
    {
        $this->getFactory()->createCombinedProductAbstractBulkPdoDataSetWriter()->write($dataSet);
    }

    public function flushCombinedProductAbstractDataImporter(): void
    {
        $this->getFactory()->createCombinedProductAbstractPropelDataSetWriter()->flush();
    }

    public function flushCombinedProductAbstractPdoDataImporter(): void
    {
        $this->getFactory()->createCombinedProductAbstractBulkPdoDataSetWriter()->flush();
    }

    public function writeCombinedProductConcreteDataSet(DataSetInterface $dataSet): void
    {
        $this->getFactory()->createCombinedProductConcretePropelDataSetWriter()->write($dataSet);
    }

    public function writeCombinedProductConcretePdoDataSet(DataSetInterface $dataSet): void
    {
        $this->getFactory()->createCombinedProductConcreteBulkPdoDataSetWriter()->write($dataSet);
    }

    public function flushCombinedProductConcreteDataImporter(): void
    {
        $this->getFactory()->createCombinedProductConcretePropelDataSetWriter()->flush();
    }

    public function flushCombinedProductConcretePdoDataImporter(): void
    {
        $this->getFactory()->createCombinedProductConcreteBulkPdoDataSetWriter()->flush();
    }
}

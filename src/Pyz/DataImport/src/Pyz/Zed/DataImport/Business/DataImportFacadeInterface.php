<?php

/**
 * This file is part of the Spryker Suite.
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

declare(strict_types = 1);

namespace Pyz\Zed\DataImport\Business;

use Spryker\Zed\DataImport\Business\Model\DataSet\DataSetInterface;

/**
 * @method \Pyz\Zed\DataImport\Business\DataImportBusinessFactory getFactory()
 */
interface DataImportFacadeInterface
{
    public function writeProductAbstractDataSet(DataSetInterface $dataSet): void;

    public function writeProductAbstractPdoDataSet(DataSetInterface $dataSet): void;

    public function writeProductImageDataSet(DataSetInterface $dataSet): void;

    public function writeProductImagePdoDataSet(DataSetInterface $dataSet): void;

    public function writeProductStockDataSet(DataSetInterface $dataSet): void;

    public function writeProductStockPdoDataSet(DataSetInterface $dataSet): void;

    public function flushProductAbstractPdoDataImporter(): void;

    public function flushProductAbstractDataImporter(): void;

    public function writeProductConcreteDataSet(DataSetInterface $dataSet): void;

    public function writeProductConcretePdoDataSet(DataSetInterface $dataSet): void;

    public function flushProductConcretePdoDataImporter(): void;

    public function flushProductConcreteDataImporter(): void;

    public function writeProductAbstractStoreDataSet(DataSetInterface $dataSet): void;

    public function writeProductAbstractStorePdoDataSet(DataSetInterface $dataSet): void;

    public function flushProductAbstractStoreDataImporter(): void;

    public function flushProductAbstractStorePdoDataImporter(): void;

    public function writeProductPriceDataSet(DataSetInterface $dataSet): void;

    public function writeProductPricePdoDataSet(DataSetInterface $dataSet): void;

    public function flushProductPriceDataImporter(): void;

    public function flushProductPricePdoDataImporter(): void;

    public function flushProductImageDataImporter(): void;

    public function flushProductImagePdoDataImporter(): void;

    public function flushProductStockDataImporter(): void;

    public function flushProductStockPdoDataImporter(): void;

    public function writeCombinedProductPriceDataSet(DataSetInterface $dataSet): void;

    public function writeCombinedProductPricePdoDataSet(DataSetInterface $dataSet): void;

    public function flushCombinedProductPriceDataImporter(): void;

    public function flushCombinedProductPricePdoDataImporter(): void;

    public function writeCombinedProductImageDataSet(DataSetInterface $dataSet): void;

    public function writeCombinedProductImagePdoDataSet(DataSetInterface $dataSet): void;

    public function flushCombinedProductImageDataImporter(): void;

    public function flushCombinedProductImagePdoDataImporter(): void;

    public function writeCombinedProductStockDataSet(DataSetInterface $dataSet): void;

    public function writeCombinedProductStockPdoDataSet(DataSetInterface $dataSet): void;

    public function flushCombinedProductStockDataImporter(): void;

    public function flushCombinedProductStockPdoDataImporter(): void;

    public function writeCombinedProductAbstractStoreDataSet(DataSetInterface $dataSet): void;

    public function writeCombinedProductAbstractStorePdoDataSet(DataSetInterface $dataSet): void;

    public function flushCombinedProductAbstractStoreDataImporter(): void;

    public function flushCombinedProductAbstractStorePdoDataImporter(): void;

    public function writeCombinedProductAbstractDataSet(DataSetInterface $dataSet): void;

    public function writeCombinedProductAbstractPdoDataSet(DataSetInterface $dataSet): void;

    public function flushCombinedProductAbstractDataImporter(): void;

    public function flushCombinedProductAbstractPdoDataImporter(): void;

    public function writeCombinedProductConcreteDataSet(DataSetInterface $dataSet): void;

    public function writeCombinedProductConcretePdoDataSet(DataSetInterface $dataSet): void;

    public function flushCombinedProductConcreteDataImporter(): void;

    public function flushCombinedProductConcretePdoDataImporter(): void;
}

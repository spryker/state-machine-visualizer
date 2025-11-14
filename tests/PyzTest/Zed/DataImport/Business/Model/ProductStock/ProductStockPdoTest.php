<?php

/**
 * This file is part of the Spryker Suite.
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

declare(strict_types = 1);

namespace PyzTest\Zed\DataImport\Business\Model\ProductStock;

/**
 * Auto-generated group annotations
 *
 * @group PyzTest
 * @group Zed
 * @group DataImport
 * @group Business
 * @group Model
 * @group ProductStock
 * @group ProductStockPdoTest
 * Add your own group annotations below this line
 */
class ProductStockPdoTest extends AbstractProductStockWriterTest
{
    /**
     * @var \PyzTest\Zed\DataImport\DataImportBusinessTester
     */
    protected $tester;

    /**
     * @group ProductWriterTest
     * @group ProductStockWriterTest
     * @group ProductStockWriterPropelTest
     *
     * @return void
     */
    public function testProductStockWriter(): void
    {
        $this->markTestSkippedOnDatabaseConstraintsMismatch();

        $writer = $this->getDataImportBusinessFactoryStub()->createProductStockBulkPdoWriter();

        $product = $this->tester->haveProduct();
        $store = $this->tester->getAllowedStore();

        $stockFacade = $this->getStockFacade();
        $warehouseMapping = $stockFacade->getStoreToWarehouseMapping();
        $stockName = $warehouseMapping[$store->getName()][0] ?? null;

        $dataSets = $this->createDataSets([$product->getSku()], [$stockName]);

        foreach ($dataSets as $dataSet) {
            $writer->write($dataSet);
        }
        $writer->flush();

        $this->assertImportedData($dataSets, $this->queryDataFromDB([$product->getSku()], [$stockName]));
    }
}

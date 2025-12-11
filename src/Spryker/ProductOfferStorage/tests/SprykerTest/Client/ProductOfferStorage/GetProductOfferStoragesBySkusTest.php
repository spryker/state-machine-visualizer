<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Spryker Marketplace License Agreement. See LICENSE file.
 */

namespace SprykerTest\Client\ProductOfferStorage;

use ArrayObject;
use Codeception\Test\Unit;
use Generated\Shared\Transfer\ProductOfferStorageCollectionTransfer;
use Generated\Shared\Transfer\ProductOfferStorageCriteriaTransfer;
use Generated\Shared\Transfer\ProductOfferStorageTransfer;
use PHPUnit\Framework\MockObject\MockObject;
use Spryker\Client\ProductOfferStorage\Dependency\Client\ProductOfferStorageToStorageClientInterface;
use Spryker\Client\ProductOfferStorageExtension\Dependency\Plugin\ProductOfferStorageCollectionSorterPluginInterface;
use Spryker\Client\ProductOfferStorageExtension\Dependency\Plugin\ProductOfferStorageExpanderPluginInterface;
use Spryker\Client\ProductOfferStorageExtension\Dependency\Plugin\ProductOfferStorageFilterPluginInterface;
use Spryker\Client\Store\StoreDependencyProvider;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Client
 * @group ProductOfferStorage
 * @group GetProductOfferStoragesBySkusTest
 * Add your own group annotations below this line
 */
class GetProductOfferStoragesBySkusTest extends Unit
{
    /**
     * @var \SprykerTest\Client\ProductOfferStorage\ProductOfferStorageClientTester
     */
    protected ProductOfferStorageClientTester $tester;

    /**
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->tester->setDependency(StoreDependencyProvider::PLUGINS_STORE_EXPANDER, []);
    }

    /**
     * @return void
     */
    public function testGetProductOfferStoragesBySkusReturnsEmptyCollectionWhenNoSkusProvided(): void
    {
        // Arrange
        $productOfferStorageCriteriaTransfer = (new ProductOfferStorageCriteriaTransfer())
            ->setProductConcreteSkus([]);

        // Act
        $productOfferStorageCollectionTransfer = $this->tester->getClient()->getProductOfferStoragesBySkus($productOfferStorageCriteriaTransfer);

        // Assert
        $this->assertInstanceOf(ProductOfferStorageCollectionTransfer::class, $productOfferStorageCollectionTransfer);
        $this->assertCount(0, $productOfferStorageCollectionTransfer->getProductOffers());
    }

    /**
     * @return void
     */
    public function testGetProductOfferStoragesBySkusReturnsEmptyCollectionWhenNoProductOfferReferencesFoundInStorage(): void
    {
        // Arrange
        $this->setStorageData([]);

        $productOfferStorageCriteriaTransfer = (new ProductOfferStorageCriteriaTransfer())
            ->setProductConcreteSkus([ProductOfferStorageClientTester::PRODUCT_CONCRETE_SKU_1]);

        // Act
        $productOfferStorageCollectionTransfer = $this->tester->getClient()->getProductOfferStoragesBySkus($productOfferStorageCriteriaTransfer);

        // Assert
        $this->assertInstanceOf(ProductOfferStorageCollectionTransfer::class, $productOfferStorageCollectionTransfer);
        $this->assertCount(0, $productOfferStorageCollectionTransfer->getProductOffers());
    }

    /**
     * @return void
     */
    public function testGetProductOfferStoragesBySkusReturnsProductOffersFromStorage(): void
    {
        // Arrange
        $storageData = $this->prepareStorageDataWithTwoProductOffers();
        $this->setStorageData($storageData);

        $productOfferStorageCriteriaTransfer = (new ProductOfferStorageCriteriaTransfer())
            ->setProductConcreteSkus([ProductOfferStorageClientTester::PRODUCT_CONCRETE_SKU_1]);

        // Act
        $productOfferStorageCollectionTransfer = $this->tester->getClient()->getProductOfferStoragesBySkus($productOfferStorageCriteriaTransfer);

        // Assert
        $this->assertInstanceOf(ProductOfferStorageCollectionTransfer::class, $productOfferStorageCollectionTransfer);
        $this->assertCount(2, $productOfferStorageCollectionTransfer->getProductOffers());

        $productOffers = $productOfferStorageCollectionTransfer->getProductOffers()->getArrayCopy();
        $this->assertSame(ProductOfferStorageClientTester::PRODUCT_OFFER_REFERENCE_1, $productOffers[0]->getProductOfferReference());
        $this->assertSame(ProductOfferStorageClientTester::PRODUCT_OFFER_REFERENCE_2, $productOffers[1]->getProductOfferReference());
    }

    /**
     * @return void
     */
    public function testGetProductOfferStoragesBySkusExecutesExpanderPlugins(): void
    {
        // Arrange
        $storageData = $this->prepareStorageDataWithTwoProductOffers();
        $this->setStorageData($storageData);

        $expanderPluginMock = $this->createExpanderPluginMock();
        $expanderPluginMock->expects($this->exactly(2))
            ->method('expand')
            ->willReturnCallback(function (ProductOfferStorageTransfer $transfer) {
                return $transfer->setMerchantReference(ProductOfferStorageClientTester::MERCHANT_REFERENCE_1);
            });

        $this->tester->setProductOfferStorageExpanderPlugins([$expanderPluginMock]);

        $productOfferStorageCriteriaTransfer = (new ProductOfferStorageCriteriaTransfer())
            ->setProductConcreteSkus([ProductOfferStorageClientTester::PRODUCT_CONCRETE_SKU_1]);

        // Act
        $productOfferStorageCollectionTransfer = $this->tester->getClient()->getProductOfferStoragesBySkus($productOfferStorageCriteriaTransfer);

        // Assert
        $this->assertCount(2, $productOfferStorageCollectionTransfer->getProductOffers());
        $productOffers = $productOfferStorageCollectionTransfer->getProductOffers()->getArrayCopy();
        $this->assertSame(ProductOfferStorageClientTester::MERCHANT_REFERENCE_1, $productOffers[0]->getMerchantReference());
        $this->assertSame(ProductOfferStorageClientTester::MERCHANT_REFERENCE_1, $productOffers[1]->getMerchantReference());
    }

    /**
     * @return void
     */
    public function testGetProductOfferStoragesBySkusExecutesFilterPlugins(): void
    {
        // Arrange
        $storageData = $this->prepareStorageDataWithTwoProductOffers();
        $this->setStorageData($storageData);

        $filterPluginMock = $this->createFilterPluginMock();
        $filterPluginMock->expects($this->once())
            ->method('filter')
            ->willReturnCallback(function (
                ProductOfferStorageCollectionTransfer $collectionTransfer,
                ProductOfferStorageCriteriaTransfer $criteriaTransfer,
            ) {
                $filteredOffers = array_filter(
                    $collectionTransfer->getProductOffers()->getArrayCopy(),
                    fn ($offer) => $offer->getProductOfferReference() === ProductOfferStorageClientTester::PRODUCT_OFFER_REFERENCE_1,
                );

                return $collectionTransfer->setProductOffers(new ArrayObject(array_values($filteredOffers)));
            });

        $this->tester->setProductOfferStorageFilterPlugins([$filterPluginMock]);

        $productOfferStorageCriteriaTransfer = (new ProductOfferStorageCriteriaTransfer())
            ->setProductConcreteSkus([ProductOfferStorageClientTester::PRODUCT_CONCRETE_SKU_1]);

        // Act
        $productOfferStorageCollectionTransfer = $this->tester->getClient()->getProductOfferStoragesBySkus($productOfferStorageCriteriaTransfer);

        // Assert
        $this->assertCount(1, $productOfferStorageCollectionTransfer->getProductOffers());
        $productOffers = $productOfferStorageCollectionTransfer->getProductOffers()->getArrayCopy();
        $this->assertSame(ProductOfferStorageClientTester::PRODUCT_OFFER_REFERENCE_1, $productOffers[0]->getProductOfferReference());
    }

    /**
     * @return void
     */
    public function testGetProductOfferStoragesBySkusExecutesSorterPlugin(): void
    {
        // Arrange
        $storageData = $this->prepareStorageDataWithTwoProductOffers();
        $this->setStorageData($storageData);

        $sorterPluginMock = $this->createSorterPluginMock();
        $sorterPluginMock->expects($this->once())
            ->method('sort')
            ->willReturnCallback(function (ProductOfferStorageCollectionTransfer $collectionTransfer) {
                $offers = $collectionTransfer->getProductOffers()->getArrayCopy();

                return $collectionTransfer->setProductOffers(new ArrayObject(array_reverse($offers)));
            });

        $this->tester->setProductOfferStorageCollectionSorterPlugin($sorterPluginMock);

        $productOfferStorageCriteriaTransfer = (new ProductOfferStorageCriteriaTransfer())
            ->setProductConcreteSkus([ProductOfferStorageClientTester::PRODUCT_CONCRETE_SKU_1]);

        // Act
        $productOfferStorageCollectionTransfer = $this->tester->getClient()->getProductOfferStoragesBySkus($productOfferStorageCriteriaTransfer);

        // Assert
        $this->assertCount(2, $productOfferStorageCollectionTransfer->getProductOffers());
        $productOffers = $productOfferStorageCollectionTransfer->getProductOffers()->getArrayCopy();

        $this->assertSame(ProductOfferStorageClientTester::PRODUCT_OFFER_REFERENCE_2, $productOffers[0]->getProductOfferReference());
        $this->assertSame(ProductOfferStorageClientTester::PRODUCT_OFFER_REFERENCE_1, $productOffers[1]->getProductOfferReference());
    }

    /**
     * @return void
     */
    public function testGetProductOfferStoragesBySkusMarksFirstOfferAsDefault(): void
    {
        // Arrange
        $storageData = $this->prepareStorageDataWithTwoProductOffers();
        $this->setStorageData($storageData);

        $productOfferStorageCriteriaTransfer = (new ProductOfferStorageCriteriaTransfer())
            ->setProductConcreteSkus([ProductOfferStorageClientTester::PRODUCT_CONCRETE_SKU_1]);

        // Act
        $productOfferStorageCollectionTransfer = $this->tester->getClient()->getProductOfferStoragesBySkus($productOfferStorageCriteriaTransfer);

        // Assert
        $productOffers = $productOfferStorageCollectionTransfer->getProductOffers()->getArrayCopy();
        $this->assertTrue($productOffers[0]->getIsDefault());
        $this->assertFalse($productOffers[1]->getIsDefault());
    }

    /**
     * @return void
     */
    public function testGetProductOfferStoragesBySkusHandlesMultipleSkus(): void
    {
        // Arrange
        $storageData = $this->prepareStorageDataWithMultipleSkus();
        $this->setStorageData($storageData);

        $productOfferStorageCriteriaTransfer = (new ProductOfferStorageCriteriaTransfer())
            ->setProductConcreteSkus([
                ProductOfferStorageClientTester::PRODUCT_CONCRETE_SKU_1,
                ProductOfferStorageClientTester::PRODUCT_CONCRETE_SKU_2,
            ]);

        // Act
        $productOfferStorageCollectionTransfer = $this->tester->getClient()->getProductOfferStoragesBySkus($productOfferStorageCriteriaTransfer);

        // Assert
        $this->assertCount(3, $productOfferStorageCollectionTransfer->getProductOffers());

        $productOfferReferences = array_map(
            fn ($offer) => $offer->getProductOfferReference(),
            $productOfferStorageCollectionTransfer->getProductOffers()->getArrayCopy(),
        );

        $this->assertContains(ProductOfferStorageClientTester::PRODUCT_OFFER_REFERENCE_1, $productOfferReferences);
        $this->assertContains(ProductOfferStorageClientTester::PRODUCT_OFFER_REFERENCE_2, $productOfferReferences);
        $this->assertContains(ProductOfferStorageClientTester::PRODUCT_OFFER_REFERENCE_3, $productOfferReferences);
    }

    /**
     * @return void
     */
    public function testGetProductOfferStoragesBySkusFiltersOutNullAndInvalidStorageData(): void
    {
        // Arrange
        $storageData = [
            'product_concrete_product_offers:de:concrete-sku-1' => json_encode([
                ProductOfferStorageClientTester::PRODUCT_OFFER_REFERENCE_1,
                ProductOfferStorageClientTester::PRODUCT_OFFER_REFERENCE_2,
                ProductOfferStorageClientTester::PRODUCT_OFFER_REFERENCE_3,
            ]),
            'product_offer:de:offer-ref-1' => json_encode([
                'product_offer_reference' => ProductOfferStorageClientTester::PRODUCT_OFFER_REFERENCE_1,
                'product_concrete_sku' => ProductOfferStorageClientTester::PRODUCT_CONCRETE_SKU_1,
            ]),
            'product_offer:de:offer-ref-2' => null,
            'product_offer:de:offer-ref-3' => 'invalid-json',
        ];
        $this->setStorageData($storageData);

        $productOfferStorageCriteriaTransfer = (new ProductOfferStorageCriteriaTransfer())
            ->setProductConcreteSkus([ProductOfferStorageClientTester::PRODUCT_CONCRETE_SKU_1]);

        // Act
        $productOfferStorageCollectionTransfer = $this->tester->getClient()->getProductOfferStoragesBySkus($productOfferStorageCriteriaTransfer);

        // Assert
        $this->assertCount(1, $productOfferStorageCollectionTransfer->getProductOffers());
        $productOffers = $productOfferStorageCollectionTransfer->getProductOffers()->getArrayCopy();
        $this->assertSame(ProductOfferStorageClientTester::PRODUCT_OFFER_REFERENCE_1, $productOffers[0]->getProductOfferReference());
    }

    /**
     * @param array<string, string|null> $storageData
     *
     * @return void
     */
    protected function setStorageData(array $storageData): void
    {
        $storageClientMock = $this->createStorageClientMock($storageData);
        $this->tester->setStorageClientMock($storageClientMock);
    }

    /**
     * @param array<string, string|null> $storageData
     *
     * @return \Spryker\Client\ProductOfferStorage\Dependency\Client\ProductOfferStorageToStorageClientInterface
     */
    protected function createStorageClientMock(array $storageData)
    {
        $storageClientMock = $this->getMockBuilder(ProductOfferStorageToStorageClientInterface::class)
            ->getMock();

        $storageClientMock->method('getMulti')
            ->willReturnCallback(function (array $keys) use ($storageData) {
                $productOfferStorageCollectionTransfer = [];
                foreach ($keys as $key) {
                    $productOfferStorageCollectionTransfer[$key] = $storageData[$key] ?? null;
                }

                return $productOfferStorageCollectionTransfer;
            });

        return $storageClientMock;
    }

    /**
     * @return array<string, string>
     */
    protected function prepareStorageDataWithTwoProductOffers(): array
    {
        return [
            'product_concrete_product_offers:de:concrete-sku-1' => json_encode([
               0 => ProductOfferStorageClientTester::PRODUCT_OFFER_REFERENCE_1,
               1 => ProductOfferStorageClientTester::PRODUCT_OFFER_REFERENCE_2,
            ]),
            'product_offer:de:offer-ref-1' => json_encode([
                'product_offer_reference' => ProductOfferStorageClientTester::PRODUCT_OFFER_REFERENCE_1,
                'product_concrete_sku' => ProductOfferStorageClientTester::PRODUCT_CONCRETE_SKU_1,
            ]),
            'product_offer:de:offer-ref-2' => json_encode([
                'product_offer_reference' => ProductOfferStorageClientTester::PRODUCT_OFFER_REFERENCE_2,
                'product_concrete_sku' => ProductOfferStorageClientTester::PRODUCT_CONCRETE_SKU_1,
            ]),
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function prepareStorageDataWithMultipleSkus(): array
    {
        return [
            'product_concrete_product_offers:de:concrete-sku-1' => json_encode([
                0 => ProductOfferStorageClientTester::PRODUCT_OFFER_REFERENCE_1,
                1 => ProductOfferStorageClientTester::PRODUCT_OFFER_REFERENCE_2,
            ]),
            'product_concrete_product_offers:de:concrete-sku-2' => json_encode([
                0 => ProductOfferStorageClientTester::PRODUCT_OFFER_REFERENCE_3,
            ]),
            'product_offer:de:offer-ref-1' => json_encode([
                'product_offer_reference' => ProductOfferStorageClientTester::PRODUCT_OFFER_REFERENCE_1,
                'product_concrete_sku' => ProductOfferStorageClientTester::PRODUCT_CONCRETE_SKU_1,
            ]),
            'product_offer:de:offer-ref-2' => json_encode([
                'product_offer_reference' => ProductOfferStorageClientTester::PRODUCT_OFFER_REFERENCE_2,
                'product_concrete_sku' => ProductOfferStorageClientTester::PRODUCT_CONCRETE_SKU_1,
            ]),
            'product_offer:de:offer-ref-3' => json_encode([
                'product_offer_reference' => ProductOfferStorageClientTester::PRODUCT_OFFER_REFERENCE_3,
                'product_concrete_sku' => ProductOfferStorageClientTester::PRODUCT_CONCRETE_SKU_2,
            ]),
        ];
    }

    /**
     * @return \Spryker\Client\ProductOfferStorageExtension\Dependency\Plugin\ProductOfferStorageExpanderPluginInterface|\PHPUnit\Framework\MockObject\MockObject
     */
    protected function createExpanderPluginMock(): ProductOfferStorageExpanderPluginInterface|MockObject
    {
        return $this->getMockBuilder(ProductOfferStorageExpanderPluginInterface::class)
            ->onlyMethods(['expand'])
            ->getMock();
    }

    /**
     * @return \Spryker\Client\ProductOfferStorageExtension\Dependency\Plugin\ProductOfferStorageFilterPluginInterface|\PHPUnit\Framework\MockObject\MockObject
     */
    protected function createFilterPluginMock(): ProductOfferStorageFilterPluginInterface|MockObject
    {
        return $this->getMockBuilder(ProductOfferStorageFilterPluginInterface::class)
            ->onlyMethods(['filter'])
            ->getMock();
    }

    /**
     * @return \Spryker\Client\ProductOfferStorageExtension\Dependency\Plugin\ProductOfferStorageCollectionSorterPluginInterface|\PHPUnit\Framework\MockObject\MockObject
     */
    protected function createSorterPluginMock(): ProductOfferStorageCollectionSorterPluginInterface|MockObject
    {
        return $this->getMockBuilder(ProductOfferStorageCollectionSorterPluginInterface::class)
            ->onlyMethods(['sort'])
            ->getMock();
    }
}

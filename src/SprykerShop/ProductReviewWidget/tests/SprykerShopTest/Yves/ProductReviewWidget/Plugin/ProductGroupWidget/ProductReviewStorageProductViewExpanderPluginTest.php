<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerShopTest\Yves\ProductReviewWidget\Plugin\ProductGroupWidget;

use ArrayObject;
use Codeception\Test\Unit;
use Generated\Shared\Transfer\ProductReviewStorageTransfer;
use Generated\Shared\Transfer\ProductViewTransfer;
use SprykerShop\Yves\ProductReviewWidget\Dependency\Client\ProductReviewWidgetToProductReviewStorageClientInterface;
use SprykerShop\Yves\ProductReviewWidget\Plugin\ProductGroupWidget\ProductReviewStorageProductViewExpanderPlugin;
use SprykerShop\Yves\ProductReviewWidget\ProductReviewWidgetDependencyProvider;
use SprykerShopTest\Yves\ProductReviewWidget\ProductReviewWidgetTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Yves
 * @group ProductReviewWidget
 * @group Plugin
 * @group ProductGroupWidget
 * @group ProductReviewStorageProductViewExpanderPluginTest
 * Add your own group annotations below this line
 */
class ProductReviewStorageProductViewExpanderPluginTest extends Unit
{
    protected ProductReviewWidgetTester $tester;

    public function testExecuteExpandsProductViewTransfersWithCaching(): void
    {
        // Arrange
        $productViewTransfers1 = [
            (new ProductViewTransfer())->setIdProductAbstract(1),
            (new ProductViewTransfer())->setIdProductAbstract(2),
        ];

        $productViewTransfers2 = [
            (new ProductViewTransfer())->setIdProductAbstract(3),
            (new ProductViewTransfer())->setIdProductAbstract(1),
            (new ProductViewTransfer())->setIdProductAbstract(2),
        ];

        $productReviewStorageClientMock = $this->createMock(ProductReviewWidgetToProductReviewStorageClientInterface::class);
        $productReviewStorageClientMock->expects($this->exactly(2))
            ->method('findProductAbstractReviewBulk')
            ->willReturnCallback(static function (array $idProductAbstracts) {
                $availableTransfers = [
                    1 => (new ProductReviewStorageTransfer())
                        ->setIdProductAbstract(1)
                        ->setAverageRating(4.5)
                        ->setReviewCount(10),
                    2 => (new ProductReviewStorageTransfer())
                        ->setIdProductAbstract(2)
                        ->setAverageRating(3.0)
                        ->setReviewCount(5),
                    3 => (new ProductReviewStorageTransfer())
                        ->setIdProductAbstract(3)
                        ->setAverageRating(4.0)
                        ->setReviewCount(8),
                ];

                $resultTransfers = [];

                foreach (array_unique($idProductAbstracts) as $idProductAbstract) {
                    if (isset($availableTransfers[$idProductAbstract])) {
                        $resultTransfers[] = $availableTransfers[$idProductAbstract];
                    }
                }

                return new ArrayObject($resultTransfers);
            });

        $this->tester->setDependency(ProductReviewWidgetDependencyProvider::CLIENT_PRODUCT_REVIEW_STORAGE, $productReviewStorageClientMock);

        $plugin = new ProductReviewStorageProductViewExpanderPlugin();

        // Act
        $expandedProductViewTransfers1 = $plugin->execute($productViewTransfers1);
        $expandedProductViewTransfers2 = $plugin->execute($productViewTransfers2);

        // Assert
        $this->assertCount(count($productViewTransfers1), $expandedProductViewTransfers1);
        $this->assertCount(count($productViewTransfers2), $expandedProductViewTransfers2);

        $expectedRatings = [
            [$expandedProductViewTransfers1[0], 4.5, 10],
            [$expandedProductViewTransfers1[1], 3.0, 5],
            [$expandedProductViewTransfers2[0], 4.0, 8],
            [$expandedProductViewTransfers2[1], 4.5, 10],
            [$expandedProductViewTransfers2[2], 3.0, 5],
        ];

        foreach ($expectedRatings as [$productViewTransfer, $expectedAverageRating, $expectedTotalReview]) {
            $this->assertProductViewTransferRating($productViewTransfer, $expectedAverageRating, $expectedTotalReview);
        }
    }

    /**
     * @param \Generated\Shared\Transfer\ProductViewTransfer $productViewTransfer
     * @param float $expectedAverageRating
     * @param int $expectedTotalReview
     *
     * @return void
     */
    protected function assertProductViewTransferRating(
        ProductViewTransfer $productViewTransfer,
        float $expectedAverageRating,
        int $expectedTotalReview
    ): void {
        $this->assertNotNull($productViewTransfer->getRating());
        $this->assertSame($expectedAverageRating, $productViewTransfer->getRating()->getAverageRating());
        $this->assertSame($expectedTotalReview, $productViewTransfer->getRating()->getTotalReview());
    }
}

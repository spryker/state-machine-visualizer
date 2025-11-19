<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerShop\Yves\ProductReviewWidget\Expander;

use ArrayObject;
use Generated\Shared\Transfer\ProductReviewStorageTransfer;
use Generated\Shared\Transfer\ProductReviewSummaryTransfer;
use Generated\Shared\Transfer\ProductViewTransfer;
use SprykerShop\Yves\ProductReviewWidget\Dependency\Client\ProductReviewWidgetToProductReviewStorageClientInterface;

class ProductReviewStorageProductViewExpander implements ProductReviewStorageProductViewExpanderInterface
{
    /**
     * @var array<int, \Generated\Shared\Transfer\ProductReviewSummaryTransfer|null>
     */
    protected static $productAbstractReviews = [];

    public function __construct(
        protected ProductReviewWidgetToProductReviewStorageClientInterface $productReviewStorageClient
    ) {
    }

    /**
     * @param array<\Generated\Shared\Transfer\ProductViewTransfer> $productViewTransfers
     *
     * @return array<\Generated\Shared\Transfer\ProductViewTransfer>
     */
    public function expand(array $productViewTransfers): array
    {
        if (!$productViewTransfers) {
            return $productViewTransfers;
        }

        $productReviewStorageTransfers = $this->productReviewStorageClient
            ->findProductAbstractReviewBulk($this->extractProductAbstractIds($productViewTransfers));

        if (!$productReviewStorageTransfers->count()) {
            return $productViewTransfers;
        }

        $indexedReviewStorageTransfers = $this->indexProductReviewStorageTransfersById($productReviewStorageTransfers);

        foreach ($productViewTransfers as $productViewTransfer) {
            $this->expandProductViewWithReviewSummary($productViewTransfer, $indexedReviewStorageTransfers);
        }

        return $productViewTransfers;
    }

    /**
     * @param array<\Generated\Shared\Transfer\ProductViewTransfer> $productViewTransfers
     *
     * @return array<int>
     */
    protected function extractProductAbstractIds(array $productViewTransfers): array
    {
        $requestedProductAbstractIds = array_map(function (ProductViewTransfer $productViewTransfer) {
            return $productViewTransfer->getIdProductAbstract();
        }, $productViewTransfers);

        return array_diff($requestedProductAbstractIds, array_keys(static::$productAbstractReviews));
    }

    /**
     * @param \ArrayObject<int, \Generated\Shared\Transfer\ProductReviewStorageTransfer> $productReviewStorageTransfers
     *
     * @return array<int, \Generated\Shared\Transfer\ProductReviewStorageTransfer>
     */
    protected function indexProductReviewStorageTransfersById(ArrayObject $productReviewStorageTransfers): array
    {
        $indexedTransfers = [];

        foreach ($productReviewStorageTransfers as $productReviewStorageTransfer) {
            $indexedTransfers[(int)$productReviewStorageTransfer->getIdProductAbstract()] = $productReviewStorageTransfer;
        }

        return $indexedTransfers;
    }

    /**
     * @param \Generated\Shared\Transfer\ProductViewTransfer $productViewTransfer
     * @param array<int, \Generated\Shared\Transfer\ProductReviewStorageTransfer> $indexedReviewStorageTransfers
     *
     * @return void
     */
    protected function expandProductViewWithReviewSummary(
        ProductViewTransfer $productViewTransfer,
        array $indexedReviewStorageTransfers
    ): void {
        $idProductAbstract = (int)$productViewTransfer->getIdProductAbstract();

        if (isset(static::$productAbstractReviews[$idProductAbstract])) {
            $productViewTransfer->setRating(static::$productAbstractReviews[$idProductAbstract]);

            return;
        }

        if (!isset($indexedReviewStorageTransfers[$idProductAbstract])) {
            static::$productAbstractReviews[$idProductAbstract] = null;

            return;
        }

        $productReviewStorageTransfer = $indexedReviewStorageTransfers[$idProductAbstract];
        $productReviewSummaryTransfer = $productViewTransfer->getRating() ?? new ProductReviewSummaryTransfer();

        $productReviewSummaryTransfer
            ->setAverageRating($this->getAverageRating($productReviewStorageTransfer))
            ->setTotalReview($this->getReviewCount($productReviewStorageTransfer));

        $productViewTransfer->setRating($productReviewSummaryTransfer);

        static::$productAbstractReviews[$idProductAbstract] = $productReviewSummaryTransfer;
    }

    /**
     * @param \Generated\Shared\Transfer\ProductReviewStorageTransfer $productReviewStorageTransfer
     *
     * @return float
     */
    protected function getAverageRating(ProductReviewStorageTransfer $productReviewStorageTransfer): float
    {
        $averageRating = $productReviewStorageTransfer->getAverageRating();

        if ($averageRating === null) {
            return 0.0;
        }

        return (float)$averageRating;
    }

    /**
     * @param \Generated\Shared\Transfer\ProductReviewStorageTransfer $productReviewStorageTransfer
     *
     * @return int
     */
    protected function getReviewCount(ProductReviewStorageTransfer $productReviewStorageTransfer): int
    {
        return (int)$productReviewStorageTransfer->getReviewCount();
    }
}

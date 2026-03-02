<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductReviewGui\Dependency\Facade;

use Generated\Shared\Transfer\ProductReviewTransfer;

interface ProductReviewGuiToProductReviewInterface
{
    public function findProductReview(ProductReviewTransfer $productReviewTransfer): ?ProductReviewTransfer;

    public function updateProductReviewStatus(ProductReviewTransfer $productReviewTransfer): ProductReviewTransfer;

    public function deleteProductReview(ProductReviewTransfer $productReviewTransfer): void;
}

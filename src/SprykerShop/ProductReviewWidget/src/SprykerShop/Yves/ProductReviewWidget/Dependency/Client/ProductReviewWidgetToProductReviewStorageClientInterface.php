<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerShop\Yves\ProductReviewWidget\Dependency\Client;

use ArrayObject;

interface ProductReviewWidgetToProductReviewStorageClientInterface
{
    /**
     * @param int $idProductAbstract
     *
     * @return \Generated\Shared\Transfer\ProductReviewStorageTransfer
     */
    public function findProductAbstractReview($idProductAbstract);

    /**
     * @param array<int> $idProductAbstracts
     *
     * @return \ArrayObject<int, \Generated\Shared\Transfer\ProductReviewStorageTransfer>
     */
    public function findProductAbstractReviewBulk(array $idProductAbstracts): ArrayObject;
}

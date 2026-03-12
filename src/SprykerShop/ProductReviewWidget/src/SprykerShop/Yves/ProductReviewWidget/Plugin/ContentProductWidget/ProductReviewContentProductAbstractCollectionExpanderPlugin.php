<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace SprykerShop\Yves\ProductReviewWidget\Plugin\ContentProductWidget;

use Spryker\Yves\Kernel\AbstractPlugin;
use SprykerShop\Yves\ContentProductWidget\Dependency\Plugin\ContentProductAbstractCollectionExpanderPluginInterface;

/**
 * @method \SprykerShop\Yves\ProductReviewWidget\ProductReviewWidgetFactory getFactory()
 */
class ProductReviewContentProductAbstractCollectionExpanderPlugin extends AbstractPlugin implements ContentProductAbstractCollectionExpanderPluginInterface
{
    /**
     * Specification:
     * - Expands the product abstract view collection with rating per product.
     *
     * @api
     *
     * @param array<\Generated\Shared\Transfer\ProductViewTransfer> $productViewTransfers
     *
     * @return array<\Generated\Shared\Transfer\ProductViewTransfer>
     */
    public function expand(array $productViewTransfers): array
    {
        return $this->getFactory()
            ->createProductReviewStorageProductViewExpander()
            ->expand($productViewTransfers);
    }
}

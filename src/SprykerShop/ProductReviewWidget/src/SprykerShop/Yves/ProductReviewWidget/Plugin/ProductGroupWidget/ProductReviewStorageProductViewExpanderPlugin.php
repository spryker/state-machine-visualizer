<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerShop\Yves\ProductReviewWidget\Plugin\ProductGroupWidget;

use Spryker\Yves\Kernel\AbstractPlugin;
use SprykerShop\Yves\ProductGroupWidgetExtension\Dependency\Plugin\ProductViewBulkExpanderPluginInterface;

/**
 * @method \SprykerShop\Yves\ProductReviewWidget\ProductReviewWidgetFactory getFactory()
 */
class ProductReviewStorageProductViewExpanderPlugin extends AbstractPlugin implements ProductViewBulkExpanderPluginInterface
{
    /**
     * {@inheritDoc}
     * - Retrieves product reviews data from storage.
     * - Enriches the provided product view transfer with product reviews data.
     *
     * @api
     *
     * @param array<\Generated\Shared\Transfer\ProductViewTransfer> $productViewTransfers
     *
     * @return array<\Generated\Shared\Transfer\ProductViewTransfer>
     */
    public function execute(array $productViewTransfers): array
    {
        return $this->getFactory()
            ->createProductReviewStorageProductViewExpander()
            ->expand($productViewTransfers);
    }
}

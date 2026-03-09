<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerShop\Yves\ProductLabelWidget\Widget;

use Spryker\Yves\Kernel\Widget\AbstractWidget;

/**
 * @method \SprykerShop\Yves\ProductLabelWidget\ProductLabelWidgetFactory getFactory()
 */
class ProductAbstractLabelWidget extends AbstractWidget
{
    public function __construct(int $idProductAbstract)
    {
        $this->addParameter(
            'productLabelDictionaryItemTransfers',
            $this->getProductLabelDictionaryItems($idProductAbstract),
        );
    }

    public static function getName(): string
    {
        return 'ProductAbstractLabelWidget';
    }

    public static function getTemplate(): string
    {
        return '@ProductLabelWidget/views/product-label-group/product-label-group.twig';
    }

    /**
     * @param int $idProductAbstract
     *
     * @return array<\Generated\Shared\Transfer\ProductLabelDictionaryItemTransfer>
     */
    protected function getProductLabelDictionaryItems(int $idProductAbstract): array
    {
        return $this->getFactory()
            ->getProductLabelStorageClient()
            ->findLabelsByIdProductAbstract($idProductAbstract, $this->getLocale(), $this->getFactory()->getStoreClient()->getCurrentStore()->getNameOrFail());
    }
}

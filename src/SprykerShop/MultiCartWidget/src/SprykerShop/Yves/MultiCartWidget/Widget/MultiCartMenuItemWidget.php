<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerShop\Yves\MultiCartWidget\Widget;

use Spryker\Yves\Kernel\Widget\AbstractWidget;

/**
 * @method \SprykerShop\Yves\MultiCartWidget\MultiCartWidgetFactory getFactory()
 */
class MultiCartMenuItemWidget extends AbstractWidget
{
    /**
     * @var string
     */
    protected const PAGE_KEY_MULTI_CART = 'multiCart';

    public function __construct(string $activePage)
    {
        $this->addParameter('isActivePage', $this->isMultiCartPageActive($activePage));
    }

    public static function getName(): string
    {
        return 'MultiCartMenuItemWidget';
    }

    public static function getTemplate(): string
    {
        return '@MultiCartWidget/views/cart-list-menu-item/cart-list-menu-item.twig';
    }

    protected function isMultiCartPageActive(string $activePage): bool
    {
        return $activePage === static::PAGE_KEY_MULTI_CART;
    }
}

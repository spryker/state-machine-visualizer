<?php

/**
 * This file is part of the Spryker Suite.
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

declare(strict_types = 1);

namespace PyzTest\Zed\ProductRelation\PageObject;

class ProductRelationDeletePage
{
    public const string URL = '/product-relation-gui/delete/index?id-product-relation=%d';

    public const string BUTTON_DELETE_CONFIRM = 'Yes, delete this product relation';
}

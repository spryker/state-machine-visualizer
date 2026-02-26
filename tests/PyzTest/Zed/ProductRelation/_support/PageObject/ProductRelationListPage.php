<?php

/**
 * This file is part of the Spryker Suite.
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

declare(strict_types = 1);

namespace PyzTest\Zed\ProductRelation\PageObject;

class ProductRelationListPage
{
    public const string URL = '/product-relation-gui/list/index';

    public const string SELECTOR_SEARCH_INPUT = '#product-relation-table_filter input';

    public const string SELECTOR_FIRST_ID_CELL = '#product-relation-table tbody tr:first-child td:first-child';
}

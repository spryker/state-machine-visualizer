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

    public const string SELECTOR_SEARCH_INPUT = '//input[@data-qa="table-search"]';

    public const string SELECTOR_PROCESSING = '#product-relation-table_processing';
}

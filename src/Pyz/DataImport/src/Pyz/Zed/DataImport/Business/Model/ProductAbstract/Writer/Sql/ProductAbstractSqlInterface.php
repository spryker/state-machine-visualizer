<?php

/**
 * This file is part of the Spryker Suite.
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

declare(strict_types = 1);

namespace Pyz\Zed\DataImport\Business\Model\ProductAbstract\Writer\Sql;

interface ProductAbstractSqlInterface
{
    public function createAbstractProductSQL(): string;

    public function createAbstractProductLocalizedAttributesSQL(): string;

    public function createAbstractProductCategoriesSQL(): string;

    public function createAbstractProductUrlsSQL(): string;
}

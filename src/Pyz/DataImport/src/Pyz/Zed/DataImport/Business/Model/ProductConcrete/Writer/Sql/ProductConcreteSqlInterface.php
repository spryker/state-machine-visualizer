<?php

/**
 * This file is part of the Spryker Suite.
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

declare(strict_types = 1);

namespace Pyz\Zed\DataImport\Business\Model\ProductConcrete\Writer\Sql;

interface ProductConcreteSqlInterface
{
    public function createConcreteProductSQL(): string;

    public function createConcreteProductLocalizedAttributesSQL(): string;

    public function createConcreteProductSearchSQL(): string;

    public function createConcreteProductBundleSQL(): string;
}

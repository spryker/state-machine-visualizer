<?php

/**
 * This file is part of the Spryker Suite.
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

declare(strict_types = 1);

namespace Pyz\Zed\DataImport\Business\Model\ProductStock\Writer\Sql;

interface ProductStockSqlInterface
{
    public function createStockSQL(): string;

    public function createStockProductSQL(): string;

    public function createAbstractAvailabilitySQL(): string;

    public function createAvailabilitySQL(): string;
}

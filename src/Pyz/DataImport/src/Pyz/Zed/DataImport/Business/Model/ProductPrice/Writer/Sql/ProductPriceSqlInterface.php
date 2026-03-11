<?php

/**
 * This file is part of the Spryker Suite.
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

declare(strict_types = 1);

namespace Pyz\Zed\DataImport\Business\Model\ProductPrice\Writer\Sql;

interface ProductPriceSqlInterface
{
    public function createPriceProductSQL(string $idProduct, string $productTable, string $productFkKey): string;

    public function selectProductPriceSQL(string $idProduct, string $productFkKey): string;

    public function collectPriceTypes(): string;

    public function createPriceTypeSQL(): string;

    public function createPriceProductStoreSql(string $tableName, string $foreignKey, string $idProduct): string;

    public function createPriceProductDefaultSql(): string;

    public function convertStoreNameToId(): string;

    public function convertCurrencyNameToId(): string;

    public function convertProductSkuToId(string $tableName, string $fieldName): string;
}

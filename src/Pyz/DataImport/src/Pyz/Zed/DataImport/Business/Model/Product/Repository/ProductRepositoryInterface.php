<?php

/**
 * This file is part of the Spryker Suite.
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

declare(strict_types = 1);

namespace Pyz\Zed\DataImport\Business\Model\Product\Repository;

use Generated\Shared\Transfer\PaginationTransfer;
use Orm\Zed\Product\Persistence\SpyProduct;
use Orm\Zed\Product\Persistence\SpyProductAbstract;
use Propel\Runtime\Collection\Collection;

interface ProductRepositoryInterface
{
    public function getIdProductByConcreteSku(string $sku): int;

    public function getAbstractSkuByConcreteSku(string $sku): string;

    public function getIdProductAbstractByAbstractSku(string $sku): int;

    /**
     * @param array<string> $productConcreteSkuList
     *
     * @return array<string, string>
     */
    public function getAbstractSkusByConcreteSkus(array $productConcreteSkuList): array;

    /**
     * @return array<string>
     */
    public function getSkuProductAbstractList(): array;

    /**
     * @return array<string>
     */
    public function getSkuProductConcreteList(): array;

    /**
     * @param \Generated\Shared\Transfer\PaginationTransfer $paginationTransfer
     *
     * @return \Propel\Runtime\Collection\Collection
     */
    public function getProductConcreteAttributesCollection(PaginationTransfer $paginationTransfer): Collection;

    public function addProductAbstract(SpyProductAbstract $productAbstractEntity): void;

    public function addProductConcrete(SpyProduct $productEntity, ?string $abstractSku = null): void;

    public function flush(): void;
}

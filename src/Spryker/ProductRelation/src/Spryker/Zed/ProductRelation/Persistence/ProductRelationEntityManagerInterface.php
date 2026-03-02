<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductRelation\Persistence;

use Generated\Shared\Transfer\ProductRelationTransfer;
use Generated\Shared\Transfer\ProductRelationTypeTransfer;

/**
 * @method \Spryker\Zed\ProductRelation\Persistence\ProductRelationPersistenceFactory getFactory()
 */
interface ProductRelationEntityManagerInterface
{
    public function createProductRelation(ProductRelationTransfer $productRelationTransfer): ProductRelationTransfer;

    /**
     * @param array<int> $abstractProductIds
     * @param int $idProductRelation
     *
     * @return void
     */
    public function saveRelatedProducts(array $abstractProductIds, int $idProductRelation): void;

    /**
     * @param array<int> $idStores
     * @param int $idProductRelation
     *
     * @return void
     */
    public function addProductRelationStoreRelationsForStores(
        array $idStores,
        int $idProductRelation
    ): void;

    /**
     * @param array<int> $idStores
     * @param int $idProductRelation
     *
     * @return void
     */
    public function removeProductRelationStoreRelationsForStores(
        array $idStores,
        int $idProductRelation
    ): void;

    public function saveProductRelationType(ProductRelationTypeTransfer $productRelationTypeTransfer): ProductRelationTypeTransfer;

    public function updateProductRelation(ProductRelationTransfer $productRelationTransfer): ?ProductRelationTransfer;

    public function removeRelatedProductsByIdProductRelation(int $idProductRelation): void;

    public function deleteProductRelationById(int $idProductRelation): void;

    public function deleteProductRelationStoresByIdProductRelation(int $idProductRelation): void;
}

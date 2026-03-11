<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductRelation\Persistence;

use Generated\Shared\Transfer\FilterTransfer;
use Generated\Shared\Transfer\ProductRelationCriteriaFilterTransfer;
use Generated\Shared\Transfer\ProductRelationCriteriaTransfer;
use Generated\Shared\Transfer\ProductRelationTransfer;
use Generated\Shared\Transfer\StoreRelationTransfer;

/**
 * @method \Spryker\Zed\ProductRelation\Persistence\ProductRelationPersistenceFactory getFactory()
 */
interface ProductRelationRepositoryInterface
{
    public function findProductRelationByCriteria(
        ProductRelationCriteriaTransfer $productRelationCriteriaTransfer
    ): ?ProductRelationTransfer;

    public function findProductRelationById(int $idProductRelation): ?ProductRelationTransfer;

    public function getRelatedProductsCount(ProductRelationTransfer $productRelationTransfer): int;

    /**
     * @param \Generated\Shared\Transfer\ProductRelationCriteriaFilterTransfer $productRelationCriteriaFilterTransfer
     *
     * @return array<\Generated\Shared\Transfer\ProductAbstractTransfer>
     */
    public function getRelatedProductsByCriteriaFilter(ProductRelationCriteriaFilterTransfer $productRelationCriteriaFilterTransfer): array;

    public function getProductAbstractDataById(int $idProductAbstract, int $idLocale): array;

    public function getStoreRelationByIdProductRelation(int $idProductRelation): StoreRelationTransfer;

    /**
     * @param \Generated\Shared\Transfer\ProductRelationCriteriaFilterTransfer $productRelationCriteriaFilterTransfer
     *
     * @return array<\Generated\Shared\Transfer\ProductRelationTransfer>
     */
    public function getActiveProductRelations(
        ProductRelationCriteriaFilterTransfer $productRelationCriteriaFilterTransfer
    ): array;

    public function getActiveProductRelationCount(): int;

    /**
     * @return array<\Generated\Shared\Transfer\ProductRelationTypeTransfer>
     */
    public function getProductRelationTypes(): array;

    /**
     * @param array<int> $idProductAbstracts
     *
     * @return array<\Generated\Shared\Transfer\ProductRelationTransfer>
     */
    public function getProductRelationsByProductAbstractIds(array $idProductAbstracts): array;

    /**
     * @param array<int> $productRelationIds
     *
     * @return array<int>
     */
    public function getProductAbstractIdsByProductRelationIds(
        array $productRelationIds
    ): array;

    /**
     * @param \Generated\Shared\Transfer\FilterTransfer $filterTransfer
     *
     * @return array<\Generated\Shared\Transfer\ProductRelationTransfer>
     */
    public function findProductRelationsForFilter(FilterTransfer $filterTransfer): array;

    /**
     * @param \Generated\Shared\Transfer\ProductRelationCriteriaTransfer $productRelationCriteriaTransfer
     *
     * @return array<string>
     */
    public function getStoresByProductRelationCriteria(ProductRelationCriteriaTransfer $productRelationCriteriaTransfer): array;
}

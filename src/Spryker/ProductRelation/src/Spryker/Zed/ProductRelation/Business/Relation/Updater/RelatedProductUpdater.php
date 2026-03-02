<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductRelation\Business\Relation\Updater;

use Generated\Shared\Transfer\ProductRelationTransfer;
use Spryker\Zed\ProductRelation\Business\Relation\Reader\RelatedProductReaderInterface;
use Spryker\Zed\ProductRelation\Persistence\ProductRelationEntityManagerInterface;

class RelatedProductUpdater implements RelatedProductUpdaterInterface
{
    /**
     * @var \Spryker\Zed\ProductRelation\Business\Relation\Reader\RelatedProductReaderInterface
     */
    protected $relatedProductReader;

    /**
     * @var \Spryker\Zed\ProductRelation\Persistence\ProductRelationEntityManagerInterface
     */
    protected $productRelationEntityManager;

    public function __construct(
        RelatedProductReaderInterface $relatedProductReader,
        ProductRelationEntityManagerInterface $productRelationEntityManager
    ) {
        $this->relatedProductReader = $relatedProductReader;
        $this->productRelationEntityManager = $productRelationEntityManager;
    }

    public function updateAllRelatedProducts(ProductRelationTransfer $productRelationTransfer): void
    {
        $productRelationTransfer->requireIdProductRelation();

        foreach ($this->relatedProductReader->getRelatedProducts($productRelationTransfer) as $relatedProductTransfers) {
            foreach ($relatedProductTransfers as $relatedProductTransfer) {
                $relatedProductTransfer->getAttributes();
            }
            $productAbstractIds = $this->collectProductAbstractIds($relatedProductTransfers);

            $this->productRelationEntityManager->saveRelatedProducts(
                $productAbstractIds,
                $productRelationTransfer->getIdProductRelation(),
            );
        }
    }

    /**
     * @param array<\Generated\Shared\Transfer\ProductAbstractTransfer> $relatedProductTransfers
     *
     * @return array<int>
     */
    protected function collectProductAbstractIds(array $relatedProductTransfers): array
    {
        $productAbstractIds = [];

        foreach ($relatedProductTransfers as $relatedProductTransfer) {
            $productAbstractIds[] = $relatedProductTransfer->getIdProductAbstract();
        }

        return $productAbstractIds;
    }
}

<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\MerchantRelationshipProductList\Persistence\Propel\Mapper;

use Generated\Shared\Transfer\ProductListCollectionTransfer;
use Generated\Shared\Transfer\ProductListTransfer;
use Orm\Zed\ProductList\Persistence\SpyProductList;
use Propel\Runtime\Collection\Collection;

class MerchantRelationshipProductListMapper implements MerchantRelationshipProductListMapperInterface
{
    public function mapProductList(
        SpyProductList $spyProductList,
        ProductListTransfer $productListTransfer
    ): ProductListTransfer {
        $productListTransfer->fromArray($spyProductList->toArray(), true);

        return $productListTransfer;
    }

    /**
     * @param \Propel\Runtime\Collection\Collection<\Orm\Zed\ProductList\Persistence\SpyProductList> $productListEntities
     * @param \Generated\Shared\Transfer\ProductListCollectionTransfer $productListCollectionTransfer
     *
     * @return \Generated\Shared\Transfer\ProductListCollectionTransfer
     */
    public function mapProductListCollection(
        Collection $productListEntities,
        ProductListCollectionTransfer $productListCollectionTransfer
    ): ProductListCollectionTransfer {
        foreach ($productListEntities as $productListEntity) {
            $productListCollectionTransfer->addProductList(
                $this->mapProductList($productListEntity, new ProductListTransfer()),
            );
        }

        return $productListCollectionTransfer;
    }
}

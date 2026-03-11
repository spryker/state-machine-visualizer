<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductDiscontinued\Persistence\Propel\Mapper;

use ArrayObject;
use Generated\Shared\Transfer\ProductDiscontinuedCollectionTransfer;
use Generated\Shared\Transfer\ProductDiscontinuedNoteTransfer;
use Generated\Shared\Transfer\ProductDiscontinuedTransfer;
use Orm\Zed\ProductDiscontinued\Persistence\SpyProductDiscontinued;
use Propel\Runtime\Collection\Collection;

class ProductDiscontinuedMapper implements ProductDiscontinuedMapperInterface
{
    public function mapProductDiscontinuedEntityToProductDiscontinuedTransfer(
        SpyProductDiscontinued $productDiscontinuedEntity,
        ProductDiscontinuedTransfer $productDiscontinuedTransfer
    ): ProductDiscontinuedTransfer {
        $productDiscontinuedTransfer->fromArray($productDiscontinuedEntity->toArray(), true);
        $productDiscontinuedTransfer->setSku($productDiscontinuedEntity->getProduct()->getSku());

        $productDiscontinuedEntity->initSpyProductDiscontinuedNotes(false);
        $productDiscontinuedTransfer->setProductDiscontinuedNotes(
            $this->mapProductDiscontinuedNotes($productDiscontinuedEntity),
        );

        return $productDiscontinuedTransfer;
    }

    /**
     * @param \Propel\Runtime\Collection\Collection<\Orm\Zed\ProductDiscontinued\Persistence\SpyProductDiscontinued> $productDiscontinuedEntities
     * @param \Generated\Shared\Transfer\ProductDiscontinuedCollectionTransfer $productDiscontinuedCollectionTransfer
     *
     * @return \Generated\Shared\Transfer\ProductDiscontinuedCollectionTransfer
     */
    public function mapProductDiscontinuedEntitiesToProductDiscontinuedCollectionTransfer(
        Collection $productDiscontinuedEntities,
        ProductDiscontinuedCollectionTransfer $productDiscontinuedCollectionTransfer
    ): ProductDiscontinuedCollectionTransfer {
        foreach ($productDiscontinuedEntities as $productDiscontinuedEntity) {
            $productDiscontinuedCollectionTransfer->addDiscontinuedProduct(
                $this->mapProductDiscontinuedEntityToProductDiscontinuedTransfer(
                    $productDiscontinuedEntity,
                    new ProductDiscontinuedTransfer(),
                ),
            );
        }

        return $productDiscontinuedCollectionTransfer;
    }

    public function mapProductDiscontinuedTransferToProductDiscontinuedEntity(
        ProductDiscontinuedTransfer $productDiscontinuedTransfer,
        SpyProductDiscontinued $productDiscontinuedEntity
    ): SpyProductDiscontinued {
        $productDiscontinuedEntity->fromArray($productDiscontinuedTransfer->toArray());

        return $productDiscontinuedEntity;
    }

    /**
     * @param \Orm\Zed\ProductDiscontinued\Persistence\SpyProductDiscontinued $productDiscontinuedEntity
     *
     * @return \ArrayObject<int, \Generated\Shared\Transfer\ProductDiscontinuedNoteTransfer>
     */
    protected function mapProductDiscontinuedNotes(SpyProductDiscontinued $productDiscontinuedEntity): ArrayObject
    {
        $discontinuedNoteTransfers = [];
        foreach ($productDiscontinuedEntity->getSpyProductDiscontinuedNotes() as $discontinuedNoteEntityTransfer) {
            $discontinuedNoteTransfers[] = (new ProductDiscontinuedNoteTransfer())
                ->fromArray($discontinuedNoteEntityTransfer->toArray(), true);
        }

        /** @var array<\Generated\Shared\Transfer\ProductDiscontinuedNoteTransfer> $discontinuedNoteTransfers */
        return new ArrayObject($discontinuedNoteTransfers);
    }
}

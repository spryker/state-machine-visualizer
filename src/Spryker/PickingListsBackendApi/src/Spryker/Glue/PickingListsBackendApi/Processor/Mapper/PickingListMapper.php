<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Glue\PickingListsBackendApi\Processor\Mapper;

use ArrayObject;
use Generated\Shared\Transfer\GlueRequestTransfer;
use Generated\Shared\Transfer\GlueResourceTransfer;
use Generated\Shared\Transfer\PickingListConditionsTransfer;
use Generated\Shared\Transfer\PickingListCriteriaTransfer;
use Generated\Shared\Transfer\PickingListItemTransfer;
use Generated\Shared\Transfer\PickingListsBackendApiAttributesTransfer;
use Generated\Shared\Transfer\PickingListTransfer;
use Generated\Shared\Transfer\UserTransfer;
use Spryker\Glue\PickingListsBackendApi\Processor\Grouper\PickingListItemGrouperInterface;

class PickingListMapper implements PickingListMapperInterface
{
    /**
     * @var string
     */
    protected const FILTER_FIELD_PICKING_LISTS_STATUS = 'status';

    /**
     * @var \Spryker\Glue\PickingListsBackendApi\Processor\Mapper\PickingListItemMapperInterface
     */
    protected PickingListItemMapperInterface $pickingListItemMapper;

    /**
     * @var \Spryker\Glue\PickingListsBackendApi\Processor\Mapper\UserMapperInterface
     */
    protected UserMapperInterface $userMapper;

    /**
     * @var \Spryker\Glue\PickingListsBackendApi\Processor\Grouper\PickingListItemGrouperInterface
     */
    protected PickingListItemGrouperInterface $pickingListItemGrouper;

    public function __construct(
        PickingListItemMapperInterface $pickingListItemMapper,
        UserMapperInterface $userMapper,
        PickingListItemGrouperInterface $pickingListItemGrouper
    ) {
        $this->pickingListItemMapper = $pickingListItemMapper;
        $this->userMapper = $userMapper;
        $this->pickingListItemGrouper = $pickingListItemGrouper;
    }

    public function mapGlueRequestTransferToPickingListTransfer(
        GlueRequestTransfer $glueRequestTransfer,
        PickingListTransfer $pickingListTransfer
    ): PickingListTransfer {
        return $pickingListTransfer->setUser(
            $this->userMapper->mapGlueRequestTransferToUserTransfer($glueRequestTransfer, new UserTransfer()),
        );
    }

    public function mapPickingListTransferToPickingListsBackendApiAttributesTransfer(
        PickingListTransfer $pickingListTransfer,
        PickingListsBackendApiAttributesTransfer $pickingListsBackendApiAttributesTransfer
    ): PickingListsBackendApiAttributesTransfer {
        return $pickingListsBackendApiAttributesTransfer->fromArray(
            $pickingListTransfer->toArray(),
            true,
        );
    }

    /**
     * @param \ArrayObject<array-key, \Generated\Shared\Transfer\GlueResourceTransfer> $glueResourceTransferCollection
     * @param \Generated\Shared\Transfer\PickingListTransfer $pickingListTransfer
     *
     * @return \Generated\Shared\Transfer\PickingListTransfer
     */
    public function mapPickingListItemGlueResourceTransferCollectionToPickingListTransfer(
        ArrayObject $glueResourceTransferCollection,
        PickingListTransfer $pickingListTransfer
    ): PickingListTransfer {
        $pickingListItemTransferCollectionIndexedByUuid = $this->pickingListItemGrouper
            ->getPickingListItemTransferCollectionIndexedByUuid($pickingListTransfer);
        $pickingListTransfer->setPickingListItems(new ArrayObject());

        foreach ($glueResourceTransferCollection as $glueResourceTransfer) {
            $pickingListItemTransfer = $this->getPickingListItemTransfer(
                $pickingListItemTransferCollectionIndexedByUuid,
                $glueResourceTransfer,
            );

            $pickingListItemTransfer = $this->pickingListItemMapper
                ->mapPickingListItemGlueResourceTransferToPickingListItemTransfer(
                    $glueResourceTransfer,
                    $pickingListItemTransfer,
                );

            $pickingListTransfer->addPickingListItem($pickingListItemTransfer);
        }

        return $pickingListTransfer;
    }

    public function mapGlueRequestTransferToPickingListCriteriaTransfer(
        GlueRequestTransfer $glueRequestTransfer,
        PickingListCriteriaTransfer $pickingListCriteriaTransfer
    ): PickingListCriteriaTransfer {
        $this->mapGlueRequestTransferToPickingListConditionsTransfer($glueRequestTransfer, $pickingListCriteriaTransfer->getPickingListConditionsOrFail());

        $pickingListCriteriaTransfer->setPagination($glueRequestTransfer->getPagination())
            ->setSortCollection($glueRequestTransfer->getSortings());

        return $pickingListCriteriaTransfer;
    }

    public function mapGlueRequestTransferToPickingListConditionsTransfer(
        GlueRequestTransfer $glueRequestTransfer,
        PickingListConditionsTransfer $pickingListConditionsTransfer
    ): PickingListConditionsTransfer {
        foreach ($glueRequestTransfer->getFilters() as $glueFilterTransfer) {
            if ($glueFilterTransfer->getField() !== static::FILTER_FIELD_PICKING_LISTS_STATUS) {
                continue;
            }

            $pickingListConditionsTransfer->addStatus($glueFilterTransfer->getValueOrFail());
        }

        return $pickingListConditionsTransfer;
    }

    /**
     * @param array<string, \Generated\Shared\Transfer\PickingListItemTransfer> $pickingListItemTransferCollectionIndexedByUuid
     * @param \Generated\Shared\Transfer\GlueResourceTransfer $glueResourceTransfer
     *
     * @return \Generated\Shared\Transfer\PickingListItemTransfer
     */
    protected function getPickingListItemTransfer(
        array $pickingListItemTransferCollectionIndexedByUuid,
        GlueResourceTransfer $glueResourceTransfer
    ): PickingListItemTransfer {
        if (!isset($pickingListItemTransferCollectionIndexedByUuid[$glueResourceTransfer->getIdOrFail()])) {
            return new PickingListItemTransfer();
        }

        return $pickingListItemTransferCollectionIndexedByUuid[$glueResourceTransfer->getIdOrFail()];
    }
}

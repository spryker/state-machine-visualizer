<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Glue\PickingListsBackendApi\Processor\Mapper;

use ArrayObject;
use Generated\Shared\Transfer\GlueRequestTransfer;
use Generated\Shared\Transfer\PickingListConditionsTransfer;
use Generated\Shared\Transfer\PickingListCriteriaTransfer;
use Generated\Shared\Transfer\PickingListsBackendApiAttributesTransfer;
use Generated\Shared\Transfer\PickingListTransfer;

interface PickingListMapperInterface
{
    public function mapGlueRequestTransferToPickingListTransfer(
        GlueRequestTransfer $glueRequestTransfer,
        PickingListTransfer $pickingListTransfer
    ): PickingListTransfer;

    public function mapPickingListTransferToPickingListsBackendApiAttributesTransfer(
        PickingListTransfer $pickingListTransfer,
        PickingListsBackendApiAttributesTransfer $pickingListsBackendApiAttributesTransfer
    ): PickingListsBackendApiAttributesTransfer;

    /**
     * @param \ArrayObject<array-key, \Generated\Shared\Transfer\GlueResourceTransfer> $glueResourceTransferCollection
     * @param \Generated\Shared\Transfer\PickingListTransfer $pickingListTransfer
     *
     * @return \Generated\Shared\Transfer\PickingListTransfer
     */
    public function mapPickingListItemGlueResourceTransferCollectionToPickingListTransfer(
        ArrayObject $glueResourceTransferCollection,
        PickingListTransfer $pickingListTransfer
    ): PickingListTransfer;

    public function mapGlueRequestTransferToPickingListConditionsTransfer(
        GlueRequestTransfer $glueRequestTransfer,
        PickingListConditionsTransfer $pickingListConditionsTransfer
    ): PickingListConditionsTransfer;

    public function mapGlueRequestTransferToPickingListCriteriaTransfer(
        GlueRequestTransfer $glueRequestTransfer,
        PickingListCriteriaTransfer $pickingListCriteriaTransfer
    ): PickingListCriteriaTransfer;
}

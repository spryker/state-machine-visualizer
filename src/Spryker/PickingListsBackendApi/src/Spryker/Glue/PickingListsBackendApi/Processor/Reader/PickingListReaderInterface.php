<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Glue\PickingListsBackendApi\Processor\Reader;

use Generated\Shared\Transfer\GlueRequestTransfer;
use Generated\Shared\Transfer\GlueResponseTransfer;
use Generated\Shared\Transfer\PickingListCollectionTransfer;
use Generated\Shared\Transfer\PickingListTransfer;

interface PickingListReaderInterface
{
    public function getPickingListByPickingListUuid(string $pickingListUuid): PickingListTransfer;

    public function getPickingListCollection(
        GlueRequestTransfer $glueRequestTransfer
    ): GlueResponseTransfer;

    public function getPickingList(
        string $uuid,
        GlueRequestTransfer $glueRequestTransfer
    ): GlueResponseTransfer;

    /**
     * @param array<string> $pickingListUuids
     *
     * @return \Generated\Shared\Transfer\PickingListCollectionTransfer
     */
    public function getPickingListCollectionByPickingListUuids(array $pickingListUuids): PickingListCollectionTransfer;
}

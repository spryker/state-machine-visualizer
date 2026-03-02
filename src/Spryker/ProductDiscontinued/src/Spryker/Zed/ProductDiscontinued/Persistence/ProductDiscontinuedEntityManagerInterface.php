<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductDiscontinued\Persistence;

use Generated\Shared\Transfer\ProductDiscontinuedNoteTransfer;
use Generated\Shared\Transfer\ProductDiscontinuedTransfer;

interface ProductDiscontinuedEntityManagerInterface
{
    public function saveProductDiscontinued(ProductDiscontinuedTransfer $productDiscontinuedTransfer): ProductDiscontinuedTransfer;

    public function deleteProductDiscontinued(ProductDiscontinuedTransfer $productDiscontinuedTransfer): void;

    public function saveProductDiscontinuedNote(ProductDiscontinuedNoteTransfer $discontinuedNoteTransfer): ProductDiscontinuedNoteTransfer;

    public function deleteProductDiscontinuedNotes(ProductDiscontinuedTransfer $productDiscontinuedTransfer): void;

    /**
     * @param array<int> $productDiscontinuedIds
     *
     * @return void
     */
    public function deleteProductDiscontinuedInBulk(array $productDiscontinuedIds): void;

    /**
     * @param array<int> $productDiscontinuedIds
     *
     * @return void
     */
    public function deleteProductDiscontinuedNotesInBulk(array $productDiscontinuedIds): void;
}

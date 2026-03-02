<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\CategoryImage\Persistence;

use Generated\Shared\Transfer\CategoryImageSetTransfer;
use Generated\Shared\Transfer\CategoryImageTransfer;

/**
 * @method \Spryker\Zed\CategoryImage\Persistence\CategoryImagePersistenceFactory getFactory()
 */
interface CategoryImageEntityManagerInterface
{
    public function saveCategoryImage(
        CategoryImageTransfer $categoryImageTransfer,
        int $idCategoryImageSet
    ): CategoryImageTransfer;

    public function saveCategoryImageSet(CategoryImageSetTransfer $categoryImageSetTransfer): CategoryImageSetTransfer;

    public function deleteCategoryImageSetById(int $idCategoryImageSet): void;

    public function deleteCategoryImageFromImageSetById(int $idCategoryImage, int $idCategoryImageSet): void;
}

<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\CategoryImage\Persistence\Propel\Mapper;

use Generated\Shared\Transfer\CategoryImageSetTransfer;
use Generated\Shared\Transfer\CategoryImageTransfer;
use Orm\Zed\CategoryImage\Persistence\SpyCategoryImage;
use Orm\Zed\CategoryImage\Persistence\SpyCategoryImageSet;
use Propel\Runtime\Collection\Collection;
use Propel\Runtime\Collection\ObjectCollection;

interface CategoryImageMapperInterface
{
    /**
     * @param \Propel\Runtime\Collection\Collection<\Orm\Zed\CategoryImage\Persistence\SpyCategoryImageSet> $categoryImageSetEntityCollection
     *
     * @return array<\Generated\Shared\Transfer\CategoryImageSetTransfer>
     */
    public function mapCategoryImageSetCollection(Collection $categoryImageSetEntityCollection): array;

    public function mapCategoryImageSet(SpyCategoryImageSet $categoryImageSetEntity): CategoryImageSetTransfer;

    /**
     * @param \Propel\Runtime\Collection\ObjectCollection<\Orm\Zed\CategoryImage\Persistence\SpyCategoryImage> $categoryImageEntityCollection
     * @param \Orm\Zed\CategoryImage\Persistence\SpyCategoryImageSet|null $categoryImageSetEntity
     *
     * @return array<\Generated\Shared\Transfer\CategoryImageTransfer>
     */
    public function mapCategoryImageCollection(ObjectCollection $categoryImageEntityCollection, ?SpyCategoryImageSet $categoryImageSetEntity): array;

    public function mapCategoryImage(SpyCategoryImage $categoryImageEntity, SpyCategoryImageSet $categoryImageSetEntity): CategoryImageTransfer;

    public function mapCategoryImageToEntity(SpyCategoryImage $categoryImageEntity, CategoryImageTransfer $categoryImageTransfer): SpyCategoryImage;

    public function mapCategoryImageSetToEntity(
        SpyCategoryImageSet $categoryImageSetEntity,
        CategoryImageSetTransfer $categoryImageSetTransfer
    ): SpyCategoryImageSet;
}

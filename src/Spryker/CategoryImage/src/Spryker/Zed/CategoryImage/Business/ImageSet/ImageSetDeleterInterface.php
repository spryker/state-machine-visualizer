<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\CategoryImage\Business\ImageSet;

interface ImageSetDeleterInterface
{
    public function deleteCategoryImageSetsByIdCategory(int $idCategory): void;
}

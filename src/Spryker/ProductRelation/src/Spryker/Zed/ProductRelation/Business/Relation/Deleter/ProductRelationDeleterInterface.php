<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductRelation\Business\Relation\Deleter;

use Generated\Shared\Transfer\ProductRelationResponseTransfer;

interface ProductRelationDeleterInterface
{
    public function deleteProductRelation(int $idProductRelation): ProductRelationResponseTransfer;
}

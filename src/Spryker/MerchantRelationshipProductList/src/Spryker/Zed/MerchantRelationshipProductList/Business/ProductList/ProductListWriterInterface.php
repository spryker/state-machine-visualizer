<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\MerchantRelationshipProductList\Business\ProductList;

use Generated\Shared\Transfer\MerchantRelationshipTransfer;

interface ProductListWriterInterface
{
    public function deleteProductListsByMerchantRelationship(
        MerchantRelationshipTransfer $merchantRelationshipTransfer
    ): void;

    public function updateProductListMerchantRelationshipAssignments(MerchantRelationshipTransfer $merchantRelationshipTransfer): MerchantRelationshipTransfer;

    public function clearMerchantRelationshipFromProductLists(
        MerchantRelationshipTransfer $merchantRelationshipTransfer
    ): void;
}

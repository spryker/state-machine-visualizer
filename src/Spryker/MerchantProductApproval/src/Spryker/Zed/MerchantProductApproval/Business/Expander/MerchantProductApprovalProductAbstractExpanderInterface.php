<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Spryker Marketplace License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\MerchantProductApproval\Business\Expander;

use Generated\Shared\Transfer\ProductAbstractTransfer;

interface MerchantProductApprovalProductAbstractExpanderInterface
{
    public function expand(ProductAbstractTransfer $productAbstractTransfer): ProductAbstractTransfer;
}

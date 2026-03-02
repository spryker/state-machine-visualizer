<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Spryker Marketplace License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\MerchantSalesReturn\Business\Creator;

use Generated\Shared\Transfer\ReturnTransfer;

interface MerchantReturnCreatorInterface
{
    public function preCreate(ReturnTransfer $returnTransfer): ReturnTransfer;
}

<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\MerchantCommission\Business\Creator;

use Generated\Shared\Transfer\MerchantCommissionTransfer;

interface MerchantCommissionStoreCreatorInterface
{
    public function createMerchantCommissionStoreRelations(
        MerchantCommissionTransfer $merchantCommissionTransfer
    ): MerchantCommissionTransfer;
}

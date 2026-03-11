<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Spryker Marketplace License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\MerchantProfile\Business\MerchantProfile;

use Generated\Shared\Transfer\MerchantProfileTransfer;
use Generated\Shared\Transfer\MerchantResponseTransfer;
use Generated\Shared\Transfer\MerchantTransfer;

interface MerchantProfileWriterInterface
{
    public function create(MerchantProfileTransfer $merchantProfileTransfer): MerchantProfileTransfer;

    public function update(MerchantProfileTransfer $merchantProfileTransfer): MerchantProfileTransfer;

    public function postUpdateMerchant(MerchantTransfer $merchantTransfer): MerchantResponseTransfer;
}

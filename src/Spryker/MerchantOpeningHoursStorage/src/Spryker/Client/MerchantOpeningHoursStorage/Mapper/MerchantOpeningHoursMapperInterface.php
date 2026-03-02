<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Spryker Marketplace License Agreement. See LICENSE file.
 */

namespace Spryker\Client\MerchantOpeningHoursStorage\Mapper;

use Generated\Shared\Transfer\MerchantOpeningHoursStorageTransfer;

interface MerchantOpeningHoursMapperInterface
{
    public function mapMerchantOpeningHoursStorageDataToMerchantOpeningHoursStorageTransfer(
        array $merchantOpeningHoursStorageData,
        MerchantOpeningHoursStorageTransfer $merchantOpeningHoursStorageTransfer
    ): MerchantOpeningHoursStorageTransfer;
}

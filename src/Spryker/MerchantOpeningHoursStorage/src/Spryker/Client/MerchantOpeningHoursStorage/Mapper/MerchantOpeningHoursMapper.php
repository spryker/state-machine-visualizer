<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Spryker Marketplace License Agreement. See LICENSE file.
 */

namespace Spryker\Client\MerchantOpeningHoursStorage\Mapper;

use Generated\Shared\Transfer\MerchantOpeningHoursStorageTransfer;

class MerchantOpeningHoursMapper implements MerchantOpeningHoursMapperInterface
{
    public function mapMerchantOpeningHoursStorageDataToMerchantOpeningHoursStorageTransfer(
        array $merchantOpeningHoursStorageData,
        MerchantOpeningHoursStorageTransfer $merchantOpeningHoursStorageTransfer
    ): MerchantOpeningHoursStorageTransfer {
        return $merchantOpeningHoursStorageTransfer->fromArray($merchantOpeningHoursStorageData, true);
    }
}

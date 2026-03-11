<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Spryker Marketplace License Agreement. See LICENSE file.
 */

namespace Spryker\Client\MerchantOpeningHoursStorage\Reader;

use Generated\Shared\Transfer\MerchantOpeningHoursStorageTransfer;

interface MerchantOpeningHoursStorageReaderInterface
{
    public function findMerchantOpeningHoursByIdMerchant(int $idMerchant): ?MerchantOpeningHoursStorageTransfer;

    /**
     * @param array<int> $merchantIds
     *
     * @return array<\Generated\Shared\Transfer\MerchantOpeningHoursStorageTransfer>
     */
    public function getMerchantOpeningHoursByMerchantIds(array $merchantIds): array;
}

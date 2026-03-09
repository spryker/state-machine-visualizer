<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace Spryker\Zed\MerchantDataImport\Dependency\Facade;

use Generated\Shared\Transfer\MerchantCriteriaTransfer;
use Generated\Shared\Transfer\MerchantResponseTransfer;
use Generated\Shared\Transfer\MerchantTransfer;

interface MerchantDataImportToMerchantFacadeInterface
{
    public function createMerchant(MerchantTransfer $merchantTransfer): MerchantResponseTransfer;

    public function updateMerchant(MerchantTransfer $merchantTransfer): MerchantResponseTransfer;

    public function findOne(MerchantCriteriaTransfer $merchantCriteriaTransfer): ?MerchantTransfer;
}

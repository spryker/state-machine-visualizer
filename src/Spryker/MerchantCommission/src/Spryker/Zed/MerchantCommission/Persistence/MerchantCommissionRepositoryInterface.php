<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\MerchantCommission\Persistence;

use Generated\Shared\Transfer\MerchantCommissionAmountCollectionTransfer;
use Generated\Shared\Transfer\MerchantCommissionAmountCriteriaTransfer;
use Generated\Shared\Transfer\MerchantCommissionCollectionTransfer;
use Generated\Shared\Transfer\MerchantCommissionCriteriaTransfer;
use Generated\Shared\Transfer\MerchantCommissionGroupCollectionTransfer;
use Generated\Shared\Transfer\MerchantCommissionGroupCriteriaTransfer;

interface MerchantCommissionRepositoryInterface
{
    public function getMerchantCommissionCollection(
        MerchantCommissionCriteriaTransfer $merchantCommissionCriteriaTransfer
    ): MerchantCommissionCollectionTransfer;

    public function getMerchantCommissionAmountCollection(
        MerchantCommissionAmountCriteriaTransfer $merchantCommissionAmountCriteriaTransfer
    ): MerchantCommissionAmountCollectionTransfer;

    public function getMerchantCommissionGroupCollection(
        MerchantCommissionGroupCriteriaTransfer $merchantCommissionGroupCriteriaTransfer
    ): MerchantCommissionGroupCollectionTransfer;

    /**
     * @param int $idMerchantCommission
     *
     * @return array<int>
     */
    public function getStoreIdsRelatedToMerchantCommission(int $idMerchantCommission): array;

    /**
     * @param int $idMerchantCommission
     *
     * @return array<int>
     */
    public function getMerchantIdsRelatedToMerchantCommission(int $idMerchantCommission): array;

    /**
     * @param array<string> $merchantCommissionKeys
     *
     * @return array<string>
     */
    public function getExistingMerchantCommissionKeys(array $merchantCommissionKeys): array;
}

<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\MerchantCommission\Persistence;

use Generated\Shared\Transfer\MerchantCommissionAmountTransfer;
use Generated\Shared\Transfer\MerchantCommissionTransfer;

interface MerchantCommissionEntityManagerInterface
{
    public function createMerchantCommission(
        MerchantCommissionTransfer $merchantCommissionTransfer
    ): MerchantCommissionTransfer;

    public function createMerchantCommissionAmount(
        MerchantCommissionAmountTransfer $merchantCommissionAmountTransfer
    ): MerchantCommissionAmountTransfer;

    /**
     * @param int $idMerchantCommission
     * @param array<int> $storeIds
     *
     * @return void
     */
    public function createMerchantCommissionStores(int $idMerchantCommission, array $storeIds): void;

    /**
     * @param int $idMerchantCommission
     * @param array<int> $merchantIds
     *
     * @return void
     */
    public function createMerchantCommissionMerchants(int $idMerchantCommission, array $merchantIds): void;

    public function updateMerchantCommission(
        MerchantCommissionTransfer $merchantCommissionTransfer
    ): MerchantCommissionTransfer;

    public function updateMerchantCommissionAmount(
        MerchantCommissionAmountTransfer $merchantCommissionAmountTransfer
    ): MerchantCommissionAmountTransfer;

    public function deleteMerchantCommissionAmount(MerchantCommissionAmountTransfer $merchantCommissionAmountTransfer): void;

    /**
     * @param int $idMerchantCommission
     * @param array<int> $storeIds
     *
     * @return void
     */
    public function deleteMerchantCommissionStores(int $idMerchantCommission, array $storeIds): void;

    /**
     * @param int $idMerchantCommission
     * @param array<int> $merchantIds
     *
     * @return void
     */
    public function deleteMerchantCommissionMerchants(int $idMerchantCommission, array $merchantIds): void;
}

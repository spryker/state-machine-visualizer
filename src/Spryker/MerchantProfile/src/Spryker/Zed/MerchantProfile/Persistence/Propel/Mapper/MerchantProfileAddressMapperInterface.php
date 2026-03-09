<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Spryker Marketplace License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\MerchantProfile\Persistence\Propel\Mapper;

use ArrayObject;
use Generated\Shared\Transfer\MerchantProfileAddressTransfer;
use Orm\Zed\MerchantProfile\Persistence\SpyMerchantProfileAddress;
use Propel\Runtime\Collection\Collection;
use Propel\Runtime\Collection\ObjectCollection;

interface MerchantProfileAddressMapperInterface
{
    public function mapMerchantProfileAddressTransferToMerchantProfileAddressEntity(
        MerchantProfileAddressTransfer $merchantProfileAddressTransfer,
        SpyMerchantProfileAddress $merchantProfileAddressEntity
    ): SpyMerchantProfileAddress;

    /**
     * @param \Propel\Runtime\Collection\ObjectCollection<\Orm\Zed\MerchantProfile\Persistence\SpyMerchantProfileAddress> $merchantProfileAddressEntities
     * @param \ArrayObject<int, \Generated\Shared\Transfer\MerchantProfileAddressTransfer> $merchantProfileAddressTransfers
     *
     * @return \ArrayObject<int, \Generated\Shared\Transfer\MerchantProfileAddressTransfer>
     */
    public function mapMerchantProfileAddressEntityCollectionToMerchantProfileAddressTransfers(
        ObjectCollection $merchantProfileAddressEntities,
        ArrayObject $merchantProfileAddressTransfers
    ): ArrayObject;

    public function mapMerchantProfileAddressEntityToMerchantProfileAddressTransfer(
        SpyMerchantProfileAddress $merchantProfileAddressEntity,
        MerchantProfileAddressTransfer $merchantProfileAddressTransfer
    ): MerchantProfileAddressTransfer;

    public function mapMerchantProfileAddressEntityCollectionToMerchantProfileAddressTransfersIndexedByMerchantReference(
        Collection $merchantProfileAddressEntities,
        array $merchantProfileAddressTransfers
    ): array;
}

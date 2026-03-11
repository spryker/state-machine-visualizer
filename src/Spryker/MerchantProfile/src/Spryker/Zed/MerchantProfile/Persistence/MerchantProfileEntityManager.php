<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Spryker Marketplace License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\MerchantProfile\Persistence;

use Generated\Shared\Transfer\MerchantProfileAddressTransfer;
use Generated\Shared\Transfer\MerchantProfileTransfer;
use Orm\Zed\MerchantProfile\Persistence\SpyMerchantProfile;
use Orm\Zed\MerchantProfile\Persistence\SpyMerchantProfileAddress;
use Spryker\Zed\Kernel\Persistence\AbstractEntityManager;
use Spryker\Zed\MerchantProfile\Persistence\Exception\MerchantProfileNotFoundException;

/**
 * @method \Spryker\Zed\MerchantProfile\Persistence\MerchantProfilePersistenceFactory getFactory()
 */
class MerchantProfileEntityManager extends AbstractEntityManager implements MerchantProfileEntityManagerInterface
{
    public function create(MerchantProfileTransfer $merchantProfileTransfer): MerchantProfileTransfer
    {
        $merchantProfileTransfer = $this->saveMerchantProfile($merchantProfileTransfer, new SpyMerchantProfile());

        return $merchantProfileTransfer;
    }

    /**
     * @param \Generated\Shared\Transfer\MerchantProfileTransfer $merchantProfileTransfer
     *
     * @throws \Spryker\Zed\MerchantProfile\Persistence\Exception\MerchantProfileNotFoundException
     *
     * @return \Generated\Shared\Transfer\MerchantProfileTransfer
     */
    public function update(MerchantProfileTransfer $merchantProfileTransfer): MerchantProfileTransfer
    {
        $merchantProfileEntity = $this->getFactory()
            ->createMerchantProfileQuery()
            ->filterByIdMerchantProfile($merchantProfileTransfer->getIdMerchantProfileOrFail())
            ->findOne();

        if ($merchantProfileEntity === null) {
            throw new MerchantProfileNotFoundException(
                sprintf(
                    'Merchant profile entity could not be found by given id %s',
                    $merchantProfileTransfer->getIdMerchantProfile(),
                ),
            );
        }

        $merchantProfileTransfer = $this->saveMerchantProfile($merchantProfileTransfer, $merchantProfileEntity);

        return $merchantProfileTransfer;
    }

    protected function saveMerchantProfile(MerchantProfileTransfer $merchantProfileTransfer, SpyMerchantProfile $merchantProfileEntity): MerchantProfileTransfer
    {
        $merchantProfileEntity = $this->getFactory()
            ->createPropelMerchantProfileMapper()
            ->mapMerchantProfileTransferToMerchantProfileEntity($merchantProfileTransfer, $merchantProfileEntity);

        $merchantProfileEntity->save();

        $merchantProfileTransfer->setIdMerchantProfile($merchantProfileEntity->getIdMerchantProfile());

        return $merchantProfileTransfer;
    }

    public function createMerchantProfileAddress(MerchantProfileAddressTransfer $merchantProfileAddressTransfer): MerchantProfileAddressTransfer
    {
        return $this->saveMerchantProfileAddress($merchantProfileAddressTransfer, new SpyMerchantProfileAddress());
    }

    public function updateMerchantProfileAddress(MerchantProfileAddressTransfer $merchantProfileAddressTransfer): MerchantProfileAddressTransfer
    {
        $merchantProfileAddressEntity = $this->getFactory()
            ->createMerchantProfileAddressQuery()
            ->filterByIdMerchantProfileAddress($merchantProfileAddressTransfer->getIdMerchantProfileAddress())
            ->findOneOrCreate();

        return $this->saveMerchantProfileAddress($merchantProfileAddressTransfer, $merchantProfileAddressEntity);
    }

    protected function saveMerchantProfileAddress(
        MerchantProfileAddressTransfer $merchantProfileAddressTransfer,
        SpyMerchantProfileAddress $merchantProfileAddressEntity
    ): MerchantProfileAddressTransfer {
        $merchantProfileAddressEntity = $this->getFactory()
            ->createMerchantProfileAddressMapper()
            ->mapMerchantProfileAddressTransferToMerchantProfileAddressEntity($merchantProfileAddressTransfer, $merchantProfileAddressEntity);

        $merchantProfileAddressEntity->save();

        $merchantProfileAddressTransfer = $this->getFactory()
            ->createMerchantProfileAddressMapper()
            ->mapMerchantProfileAddressEntityToMerchantProfileAddressTransfer($merchantProfileAddressEntity, $merchantProfileAddressTransfer);

        return $merchantProfileAddressTransfer;
    }
}

<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Spryker Marketplace License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\MerchantProfile\Persistence\Propel\Mapper;

use ArrayObject;
use Generated\Shared\Transfer\MerchantProfileCollectionTransfer;
use Generated\Shared\Transfer\MerchantProfileTransfer;
use Orm\Zed\MerchantProfile\Persistence\SpyMerchantProfile;
use Propel\Runtime\Collection\Collection;

class MerchantProfileMapper implements MerchantProfileMapperInterface
{
    /**
     * @var \Spryker\Zed\MerchantProfile\Persistence\Propel\Mapper\MerchantProfileAddressMapperInterface
     */
    protected $merchantProfileAddressMapper;

    public function __construct(MerchantProfileAddressMapperInterface $merchantProfileAddressMapper)
    {
        $this->merchantProfileAddressMapper = $merchantProfileAddressMapper;
    }

    public function mapMerchantProfileEntityToMerchantProfileTransfer(
        SpyMerchantProfile $merchantProfileEntity,
        MerchantProfileTransfer $merchantProfileTransfer
    ): MerchantProfileTransfer {
        $merchantProfileTransfer->fromArray(
            $merchantProfileEntity->toArray(),
            true,
        );

        $merchantProfileTransfer->setMerchantName($merchantProfileEntity->getSpyMerchant()->getName());
        $merchantProfileTransfer->setMerchantReference($merchantProfileEntity->getSpyMerchant()->getMerchantReference());

        $merchantProfileAddressTransfers = $this->merchantProfileAddressMapper
            ->mapMerchantProfileAddressEntityCollectionToMerchantProfileAddressTransfers(
                $merchantProfileEntity->getSpyMerchantProfileAddresses(),
                new ArrayObject(),
            );
        $merchantProfileTransfer->setAddressCollection($merchantProfileAddressTransfers);

        return $merchantProfileTransfer;
    }

    public function mapMerchantProfileTransferToMerchantProfileEntity(
        MerchantProfileTransfer $merchantProfileTransfer,
        SpyMerchantProfile $spyMerchantProfile
    ): SpyMerchantProfile {
        $spyMerchantProfile->fromArray(
            $merchantProfileTransfer->modifiedToArray(false),
        );

        return $spyMerchantProfile;
    }

    public function mapMerchantProfileEntityCollectionToMerchantProfileCollectionTransfer(
        Collection $merchantProfileEntityCollection
    ): MerchantProfileCollectionTransfer {
        $merchantProfileCollectionTransfer = new MerchantProfileCollectionTransfer();

        foreach ($merchantProfileEntityCollection as $merchantProfileEntity) {
            $merchantProfileTransfer = $this->mapMerchantProfileEntityToMerchantProfileTransfer(
                $merchantProfileEntity,
                new MerchantProfileTransfer(),
            );
            $merchantProfileCollectionTransfer->addMerchantProfile($merchantProfileTransfer);
        }

        return $merchantProfileCollectionTransfer;
    }
}

<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Spryker Marketplace License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\MerchantProfile\Helper;

use ArrayObject;
use Codeception\Module;
use Generated\Shared\DataBuilder\MerchantProfileAddressBuilder;
use Generated\Shared\DataBuilder\MerchantProfileBuilder;
use Generated\Shared\DataBuilder\MerchantProfileGlossaryAttributeValuesBuilder;
use Generated\Shared\DataBuilder\MerchantProfileLocalizedGlossaryAttributesBuilder;
use Generated\Shared\Transfer\MerchantProfileLocalizedGlossaryAttributesTransfer;
use Generated\Shared\Transfer\MerchantProfileTransfer;
use Generated\Shared\Transfer\MerchantTransfer;
use SprykerTest\Shared\Testify\Helper\LocatorHelperTrait;

class MerchantProfileHelper extends Module
{
    use LocatorHelperTrait;

    public function haveMerchantProfile(MerchantTransfer $merchantTransfer, array $seedData = []): MerchantProfileTransfer
    {
        $merchantProfileTransfer = (new MerchantProfileBuilder($seedData))->build();
        $merchantProfileTransfer->setIdMerchantProfile(null);
        $merchantProfileTransfer->setFkMerchant($merchantTransfer->getIdMerchant());
        $merchantProfileTransfer->setMerchantReference($merchantTransfer->getMerchantReference());
        $merchantProfileTransfer->setMerchantName($merchantTransfer->getName());

        $merchantProfileTransfer = $this->addMerchantProfileLocalizedGlossaryAttributes($merchantProfileTransfer);
        $merchantProfileTransfer->setAddressCollection($this->createMerchantProfileAddressTransfers());

        return $this->getLocator()
            ->merchantProfile()
            ->facade()
            ->createMerchantProfile($merchantProfileTransfer);
    }

    public function hasGlossaryKey(string $key): bool
    {
        $glossaryFacade = $this->getLocator()->glossary()->facade();

        return $glossaryFacade->hasKey($key);
    }

    protected function addMerchantProfileLocalizedGlossaryAttributes(MerchantProfileTransfer $merchantProfileTransfer): MerchantProfileTransfer
    {
        $localeTransferCollection = $this->getLocaleTransferCollection();
        $merchantProfileLocalizedGlossaryAttributes = new ArrayObject();
        foreach ($localeTransferCollection as $localeTransfer) {
            $merchantProfileLocalizedGlossaryAttributesTransfer = (new MerchantProfileLocalizedGlossaryAttributesBuilder())->build();
            $merchantProfileLocalizedGlossaryAttributesTransfer = $this->addMerchantProfileGlossaryAttributeValues($merchantProfileLocalizedGlossaryAttributesTransfer);
            $merchantProfileLocalizedGlossaryAttributesTransfer->setLocale($localeTransfer);
            $merchantProfileLocalizedGlossaryAttributes->append($merchantProfileLocalizedGlossaryAttributesTransfer);
        }
        $merchantProfileTransfer->setMerchantProfileLocalizedGlossaryAttributes($merchantProfileLocalizedGlossaryAttributes);

        return $merchantProfileTransfer;
    }

    protected function addMerchantProfileGlossaryAttributeValues(
        MerchantProfileLocalizedGlossaryAttributesTransfer $merchantProfileLocalizedGlossaryAttributesTransfer
    ): MerchantProfileLocalizedGlossaryAttributesTransfer {
        $merchantProfileGlossaryAttributeValuesTransfer = (new MerchantProfileGlossaryAttributeValuesBuilder())->build();
        $merchantProfileLocalizedGlossaryAttributesTransfer->setMerchantProfileGlossaryAttributeValues($merchantProfileGlossaryAttributeValuesTransfer);

        return $merchantProfileLocalizedGlossaryAttributesTransfer;
    }

    /**
     * @return array<\Generated\Shared\Transfer\LocaleTransfer>
     */
    protected function getLocaleTransferCollection(): array
    {
        return $this->getLocator()->locale()->facade()->getLocaleCollection();
    }

    /**
     * @return \ArrayObject<int, \Generated\Shared\Transfer\MerchantProfileAddressTransfer>
     */
    protected function createMerchantProfileAddressTransfers(): ArrayObject
    {
        $merchantProfileAddressTransfer = (new MerchantProfileAddressBuilder())->build();

        $merchantProfileAddressTransfers = new ArrayObject();
        $merchantProfileAddressTransfers->append($merchantProfileAddressTransfer);

        return $merchantProfileAddressTransfers;
    }
}

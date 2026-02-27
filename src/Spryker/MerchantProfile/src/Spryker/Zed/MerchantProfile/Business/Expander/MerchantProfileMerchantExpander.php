<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Spryker Marketplace License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\MerchantProfile\Business\Expander;

use ArrayObject;
use Generated\Shared\Transfer\MerchantCollectionTransfer;
use Generated\Shared\Transfer\MerchantProfileCollectionTransfer;
use Generated\Shared\Transfer\MerchantProfileCriteriaTransfer;
use Generated\Shared\Transfer\MerchantProfileGlossaryAttributeValuesTransfer;
use Generated\Shared\Transfer\MerchantProfileLocalizedGlossaryAttributesTransfer;
use Generated\Shared\Transfer\MerchantProfileTransfer;
use Spryker\Zed\MerchantProfile\Dependency\Facade\MerchantProfileToGlossaryFacadeInterface;
use Spryker\Zed\MerchantProfile\Dependency\Facade\MerchantProfileToLocaleFacadeInterface;
use Spryker\Zed\MerchantProfile\Persistence\MerchantProfileRepositoryInterface;

class MerchantProfileMerchantExpander implements MerchantProfileMerchantExpanderInterface
{
    /**
     * @var \Spryker\Zed\MerchantProfile\Persistence\MerchantProfileRepositoryInterface
     */
    protected MerchantProfileRepositoryInterface $merchantProfileRepository;

    /**
     * @var \Spryker\Zed\MerchantProfile\Dependency\Facade\MerchantProfileToGlossaryFacadeInterface
     */
    protected MerchantProfileToGlossaryFacadeInterface $glossaryFacade;

    /**
     * @var \Spryker\Zed\MerchantProfile\Dependency\Facade\MerchantProfileToLocaleFacadeInterface
     */
    protected MerchantProfileToLocaleFacadeInterface $localeFacade;

    /**
     * @param \Spryker\Zed\MerchantProfile\Persistence\MerchantProfileRepositoryInterface $merchantProfileRepository
     * @param \Spryker\Zed\MerchantProfile\Dependency\Facade\MerchantProfileToGlossaryFacadeInterface $glossaryFacade
     * @param \Spryker\Zed\MerchantProfile\Dependency\Facade\MerchantProfileToLocaleFacadeInterface $localeFacade
     */
    public function __construct(
        MerchantProfileRepositoryInterface $merchantProfileRepository,
        MerchantProfileToGlossaryFacadeInterface $glossaryFacade,
        MerchantProfileToLocaleFacadeInterface $localeFacade
    ) {
        $this->merchantProfileRepository = $merchantProfileRepository;
        $this->glossaryFacade = $glossaryFacade;
        $this->localeFacade = $localeFacade;
    }

    /**
     * @param \Generated\Shared\Transfer\MerchantCollectionTransfer $merchantCollectionTransfer
     *
     * @return \Generated\Shared\Transfer\MerchantCollectionTransfer
     */
    public function expand(MerchantCollectionTransfer $merchantCollectionTransfer): MerchantCollectionTransfer
    {
        if ($merchantCollectionTransfer->getMerchants()->count() === 0) {
            return $merchantCollectionTransfer;
        }

        $merchantProfileCriteriaTransfer = $this->createMerchantProfileCriteriaTransfer($merchantCollectionTransfer);
        $merchantProfileCollectionTransfer = $this->merchantProfileRepository->get($merchantProfileCriteriaTransfer);

        if ($merchantProfileCollectionTransfer->getMerchantProfiles()->count() === 0) {
            return $merchantCollectionTransfer;
        }

        $merchantProfileCollectionTransfer = $this->expandWithLocalizedGlossaryAttributes($merchantProfileCollectionTransfer);

        $merchantProfileTransfersIndexedByIdMerchant = $this->getMerchantProfileTransfersIndexedByIdMerchant($merchantProfileCollectionTransfer);

        foreach ($merchantCollectionTransfer->getMerchants() as $merchantTransfer) {
            $idMerchant = $merchantTransfer->getIdMerchant();

            if (!isset($merchantProfileTransfersIndexedByIdMerchant[$idMerchant])) {
                continue;
            }

            $merchantTransfer->setMerchantProfile($merchantProfileTransfersIndexedByIdMerchant[$idMerchant]);
        }

        return $merchantCollectionTransfer;
    }

    /**
     * @param \Generated\Shared\Transfer\MerchantCollectionTransfer $merchantCollectionTransfer
     *
     * @return \Generated\Shared\Transfer\MerchantProfileCriteriaTransfer
     */
    protected function createMerchantProfileCriteriaTransfer(
        MerchantCollectionTransfer $merchantCollectionTransfer
    ): MerchantProfileCriteriaTransfer {
        $merchantIds = [];

        foreach ($merchantCollectionTransfer->getMerchants() as $merchantTransfer) {
            $merchantIds[] = $merchantTransfer->getIdMerchantOrFail();
        }

        return (new MerchantProfileCriteriaTransfer())
            ->setMerchantIds($merchantIds);
    }

    /**
     * @param \Generated\Shared\Transfer\MerchantProfileCollectionTransfer $merchantProfileCollectionTransfer
     *
     * @return array<int, \Generated\Shared\Transfer\MerchantProfileTransfer>
     */
    protected function getMerchantProfileTransfersIndexedByIdMerchant(
        MerchantProfileCollectionTransfer $merchantProfileCollectionTransfer
    ): array {
        $merchantProfileTransfersIndexedByIdMerchant = [];

        foreach ($merchantProfileCollectionTransfer->getMerchantProfiles() as $merchantProfileTransfer) {
            $fkMerchant = $merchantProfileTransfer->getFkMerchantOrFail();
            $merchantProfileTransfersIndexedByIdMerchant[$fkMerchant] = $merchantProfileTransfer;
        }

        return $merchantProfileTransfersIndexedByIdMerchant;
    }

    /**
     * @param \Generated\Shared\Transfer\MerchantProfileCollectionTransfer $merchantProfileCollectionTransfer
     *
     * @return \Generated\Shared\Transfer\MerchantProfileCollectionTransfer
     */
    protected function expandWithLocalizedGlossaryAttributes(
        MerchantProfileCollectionTransfer $merchantProfileCollectionTransfer
    ): MerchantProfileCollectionTransfer {
        $localeTransfers = $this->localeFacade->getLocaleCollection();

        foreach ($merchantProfileCollectionTransfer->getMerchantProfiles() as $merchantProfileTransfer) {
            $localizedGlossaryAttributes = $this->getLocalizedGlossaryAttributesForMerchantProfile(
                $merchantProfileTransfer,
                $localeTransfers,
            );

            $merchantProfileTransfer->setMerchantProfileLocalizedGlossaryAttributes($localizedGlossaryAttributes);
        }

        return $merchantProfileCollectionTransfer;
    }

    /**
     * @param \Generated\Shared\Transfer\MerchantProfileTransfer $merchantProfileTransfer
     * @param array<\Generated\Shared\Transfer\LocaleTransfer> $localeTransfers
     *
     * @return \ArrayObject<int, \Generated\Shared\Transfer\MerchantProfileLocalizedGlossaryAttributesTransfer>
     */
    protected function getLocalizedGlossaryAttributesForMerchantProfile(
        MerchantProfileTransfer $merchantProfileTransfer,
        array $localeTransfers
    ): ArrayObject {
        $glossaryKeys = $this->extractGlossaryKeysFromMerchantProfile($merchantProfileTransfer);

        if ($glossaryKeys === []) {
            return new ArrayObject();
        }

        $translationTransfers = $this->glossaryFacade->getTranslationsByGlossaryKeysAndLocaleTransfers(
            array_keys($glossaryKeys),
            $localeTransfers,
        );

        $translationsByLocaleId = $this->indexTranslationsByLocaleId($translationTransfers, $glossaryKeys);

        return $this->buildLocalizedGlossaryAttributesCollection($translationsByLocaleId, $localeTransfers);
    }

    /**
     * @param \Generated\Shared\Transfer\MerchantProfileTransfer $merchantProfileTransfer
     *
     * @return array<string, string>
     */
    protected function extractGlossaryKeysFromMerchantProfile(
        MerchantProfileTransfer $merchantProfileTransfer
    ): array {
        $merchantProfileGlossaryAttributeValuesTransfer = new MerchantProfileGlossaryAttributeValuesTransfer();
        $glossaryAttributeFieldNames = $merchantProfileGlossaryAttributeValuesTransfer->toArray(true, true);
        $merchantProfileData = $merchantProfileTransfer->toArray(true, true);

        $glossaryKeys = [];
        foreach ($glossaryAttributeFieldNames as $fieldName => $value) {
            $glossaryKey = $merchantProfileData[$fieldName] ?? null;
            if ($glossaryKey !== null) {
                $glossaryKeys[$glossaryKey] = $fieldName;
            }
        }

        return $glossaryKeys;
    }

    /**
     * @param array<\Generated\Shared\Transfer\TranslationTransfer> $translationTransfers
     * @param array<string, string> $glossaryKeys
     *
     * @return array<int|string, array<string, string|null>>
     */
    protected function indexTranslationsByLocaleId(array $translationTransfers, array $glossaryKeys): array
    {
        $translationsByLocaleId = [];

        foreach ($translationTransfers as $translationTransfer) {
            $glossaryKey = $translationTransfer->getGlossaryKey()?->getKey();
            $fieldName = $glossaryKeys[$glossaryKey] ?? null;

            if ($fieldName === null) {
                continue;
            }

            $translationsByLocaleId[$translationTransfer->getFkLocale()][$fieldName] = $translationTransfer->getValue();
        }

        return $translationsByLocaleId;
    }

    /**
     * @param array<int|string, array<string, string|null>> $translationsByLocaleId
     * @param array<\Generated\Shared\Transfer\LocaleTransfer> $localeTransfers
     *
     * @return \ArrayObject<int, \Generated\Shared\Transfer\MerchantProfileLocalizedGlossaryAttributesTransfer>
     */
    protected function buildLocalizedGlossaryAttributesCollection(
        array $translationsByLocaleId,
        array $localeTransfers
    ): ArrayObject {
        $localizedGlossaryAttributesCollection = new ArrayObject();

        foreach ($localeTransfers as $localeTransfer) {
            $localeId = $localeTransfer->getIdLocale();
            $attributeValues = $translationsByLocaleId[$localeId] ?? [];

            $merchantProfileGlossaryAttributeValuesTransfer = new MerchantProfileGlossaryAttributeValuesTransfer();
            $merchantProfileGlossaryAttributeValuesTransfer->fromArray($attributeValues);

            $merchantProfileLocalizedGlossaryAttributesTransfer = (new MerchantProfileLocalizedGlossaryAttributesTransfer())
                ->setLocale($localeTransfer)
                ->setMerchantProfileGlossaryAttributeValues($merchantProfileGlossaryAttributeValuesTransfer);

            $localizedGlossaryAttributesCollection->append($merchantProfileLocalizedGlossaryAttributesTransfer);
        }

        return $localizedGlossaryAttributesCollection;
    }
}

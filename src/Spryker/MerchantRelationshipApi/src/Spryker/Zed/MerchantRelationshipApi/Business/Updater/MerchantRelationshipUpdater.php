<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\MerchantRelationshipApi\Business\Updater;

use ArrayObject;
use Generated\Shared\Transfer\ApiDataTransfer;
use Generated\Shared\Transfer\ApiItemTransfer;
use Generated\Shared\Transfer\ApiValidationErrorTransfer;
use Generated\Shared\Transfer\MerchantRelationshipApiTransfer;
use Generated\Shared\Transfer\MerchantRelationshipConditionsTransfer;
use Generated\Shared\Transfer\MerchantRelationshipCriteriaTransfer;
use Generated\Shared\Transfer\MerchantRelationshipRequestTransfer;
use Generated\Shared\Transfer\MerchantRelationshipTransfer;
use Spryker\Zed\MerchantRelationshipApi\Business\Filter\MerchantRelationshipRequestFilterInterface;
use Spryker\Zed\MerchantRelationshipApi\Business\Mapper\MerchantRelationshipMapperInterface;
use Spryker\Zed\MerchantRelationshipApi\Business\Request\MerchantRelationshipRequestDataInterface;
use Spryker\Zed\MerchantRelationshipApi\Dependency\Facade\MerchantRelationshipApiToApiFacadeInterface;
use Spryker\Zed\MerchantRelationshipApi\Dependency\Facade\MerchantRelationshipApiToMerchantRelationshipFacadeInterface;
use Spryker\Zed\MerchantRelationshipApi\MerchantRelationshipApiConfig;
use Symfony\Component\HttpFoundation\Response;

class MerchantRelationshipUpdater implements MerchantRelationshipUpdaterInterface
{
    /**
     * @var \Spryker\Zed\MerchantRelationshipApi\Dependency\Facade\MerchantRelationshipApiToMerchantRelationshipFacadeInterface
     */
    protected $merchantRelationshipFacade;

    /**
     * @var \Spryker\Zed\MerchantRelationshipApi\Dependency\Facade\MerchantRelationshipApiToApiFacadeInterface
     */
    protected $apiFacade;

    /**
     * @var \Spryker\Zed\MerchantRelationshipApi\Business\Filter\MerchantRelationshipRequestFilterInterface
     */
    protected $merchantRelationshipRequestFilter;

    /**
     * @var \Spryker\Zed\MerchantRelationshipApi\Business\Mapper\MerchantRelationshipMapperInterface
     */
    protected $merchantRelationshipMapper;

    /**
     * @var \Spryker\Zed\MerchantRelationshipApi\MerchantRelationshipApiConfig
     */
    protected $merchantRelationshipApiConfig;

    public function __construct(
        MerchantRelationshipApiToMerchantRelationshipFacadeInterface $merchantRelationshipFacade,
        MerchantRelationshipApiToApiFacadeInterface $apiFacade,
        MerchantRelationshipRequestFilterInterface $merchantRelationshipRequestFilter,
        MerchantRelationshipMapperInterface $merchantRelationshipMapper,
        MerchantRelationshipApiConfig $merchantRelationshipApiConfig
    ) {
        $this->merchantRelationshipFacade = $merchantRelationshipFacade;
        $this->apiFacade = $apiFacade;
        $this->merchantRelationshipRequestFilter = $merchantRelationshipRequestFilter;
        $this->merchantRelationshipMapper = $merchantRelationshipMapper;
        $this->merchantRelationshipApiConfig = $merchantRelationshipApiConfig;
    }

    public function updateMerchantRelationship(int $idMerchantRelationship, ApiDataTransfer $apiDataTransfer): ApiItemTransfer
    {
        $merchantRelationshipCriteriaTransfer = $this->createMerchantRelationshipCriteriaTransfer($idMerchantRelationship);

        /** @var \Generated\Shared\Transfer\MerchantRelationshipCollectionTransfer $merchantRelationshipCollectionTransfer */
        $merchantRelationshipCollectionTransfer = $this->merchantRelationshipFacade->getMerchantRelationshipCollection(
            null,
            $merchantRelationshipCriteriaTransfer,
        );

        /** @var \Generated\Shared\Transfer\MerchantRelationshipTransfer|null $merchantRelationshipTransfer */
        $merchantRelationshipTransfer = $merchantRelationshipCollectionTransfer->getMerchantRelationships()->getIterator()->current();

        if ($merchantRelationshipTransfer === null) {
            return $this->createMerchantRelationshipNotFoundError($idMerchantRelationship);
        }

        $apiDataTransfer = $this->merchantRelationshipRequestFilter->filterOutDisallowedProperties(
            $apiDataTransfer,
            $this->merchantRelationshipApiConfig->getIgnoredPropertiesForUpdate(),
        );

        $merchantRelationshipTransfer = $this->merchantRelationshipMapper->mapApiDataTransferToMerchantRelationshipTransfer(
            $apiDataTransfer,
            $merchantRelationshipTransfer,
        );
        $merchantRelationshipRequestTransfer = $this->createMerchantRelationshipRequestTransfer($merchantRelationshipTransfer);

        /** @var \Generated\Shared\Transfer\MerchantRelationshipResponseTransfer $merchantRelationshipResponseTransfer */
        $merchantRelationshipResponseTransfer = $this->merchantRelationshipFacade->updateMerchantRelationship(
            new MerchantRelationshipTransfer(),
            $merchantRelationshipRequestTransfer,
        );

        if (!$merchantRelationshipResponseTransfer->getIsSuccessful()) {
            $apiValidationErrorTransfers = $this->merchantRelationshipMapper
                ->mapMerchantRelationshipResponseTransferToApiValidationErrorTransfers(
                    $merchantRelationshipResponseTransfer,
                    new ArrayObject(),
                );

            return $this->getValidationErrorsApiItem(
                Response::HTTP_UNPROCESSABLE_ENTITY,
                $apiValidationErrorTransfers,
                (string)$idMerchantRelationship,
            );
        }

        $merchantRelationshipApiTransfer = $this->merchantRelationshipMapper->mapMerchantRelationshipTransferToMerchantRelationshipApiTransfer(
            $merchantRelationshipResponseTransfer->getMerchantRelationshipOrFail(),
            new MerchantRelationshipApiTransfer(),
        );

        return $this->apiFacade->createApiItem(
            $merchantRelationshipApiTransfer,
            (string)$merchantRelationshipApiTransfer->getIdMerchantRelationship(),
        );
    }

    /**
     * @param int $statusCode
     * @param \ArrayObject<int, \Generated\Shared\Transfer\ApiValidationErrorTransfer> $apiValidationErrorTransfers
     * @param string|null $idMerchantRelationship
     *
     * @return \Generated\Shared\Transfer\ApiItemTransfer
     */
    protected function getValidationErrorsApiItem(
        int $statusCode,
        ArrayObject $apiValidationErrorTransfers,
        ?string $idMerchantRelationship = null
    ): ApiItemTransfer {
        $apiItem = $this->apiFacade->createApiItem(
            new MerchantRelationshipApiTransfer(),
            $idMerchantRelationship,
        );

        return $apiItem
            ->setStatusCode($statusCode)
            ->setValidationErrors($apiValidationErrorTransfers);
    }

    protected function createMerchantRelationshipRequestTransfer(
        MerchantRelationshipTransfer $merchantRelationshipTransfer
    ): MerchantRelationshipRequestTransfer {
        return (new MerchantRelationshipRequestTransfer())
            ->setMerchantRelationship($merchantRelationshipTransfer);
    }

    protected function createMerchantRelationshipCriteriaTransfer(int $idMerchantRelationship): MerchantRelationshipCriteriaTransfer
    {
        $merchantRelationshipConditionsTransfer = (new MerchantRelationshipConditionsTransfer())
            ->addIdMerchantRelationship($idMerchantRelationship);

        return (new MerchantRelationshipCriteriaTransfer())
            ->setMerchantRelationshipConditions($merchantRelationshipConditionsTransfer);
    }

    protected function createMerchantRelationshipNotFoundError(int $idMerchantRelationship): ApiItemTransfer
    {
        /** @var \ArrayObject<int, \Generated\Shared\Transfer\ApiValidationErrorTransfer> $apiValidationErrorTransfers */
        $apiValidationErrorTransfers = new ArrayObject([
            (new ApiValidationErrorTransfer())
                ->setField(MerchantRelationshipRequestDataInterface::KEY_ID)
                ->addMessages(sprintf('Merchant relationship is not found for id "%s".', $idMerchantRelationship)),
        ]);

        return $this->getValidationErrorsApiItem(
            Response::HTTP_NOT_FOUND,
            $apiValidationErrorTransfers,
            (string)$idMerchantRelationship,
        );
    }
}

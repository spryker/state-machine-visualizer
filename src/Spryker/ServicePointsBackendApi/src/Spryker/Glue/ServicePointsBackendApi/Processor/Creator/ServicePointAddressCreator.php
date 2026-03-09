<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Glue\ServicePointsBackendApi\Processor\Creator;

use Generated\Shared\Transfer\GlueRequestTransfer;
use Generated\Shared\Transfer\GlueResourceTransfer;
use Generated\Shared\Transfer\GlueResponseTransfer;
use Generated\Shared\Transfer\ServicePointAddressCollectionRequestTransfer;
use Generated\Shared\Transfer\ServicePointAddressTransfer;
use Generated\Shared\Transfer\ServicePointTransfer;
use Spryker\Glue\ServicePointsBackendApi\Dependency\Facade\ServicePointsBackendApiToServicePointFacadeInterface;
use Spryker\Glue\ServicePointsBackendApi\Processor\Mapper\ServicePointAddressMapperInterface;
use Spryker\Glue\ServicePointsBackendApi\Processor\ResponseBuilder\ErrorResponseBuilderInterface;
use Spryker\Glue\ServicePointsBackendApi\Processor\ResponseBuilder\ServicePointAddressResponseBuilderInterface;
use Spryker\Glue\ServicePointsBackendApi\ServicePointsBackendApiConfig;

class ServicePointAddressCreator implements ServicePointAddressCreatorInterface
{
    /**
     * @var \Spryker\Glue\ServicePointsBackendApi\Dependency\Facade\ServicePointsBackendApiToServicePointFacadeInterface
     */
    protected ServicePointsBackendApiToServicePointFacadeInterface $servicePointFacade;

    /**
     * @var \Spryker\Glue\ServicePointsBackendApi\Processor\ResponseBuilder\ErrorResponseBuilderInterface
     */
    protected ErrorResponseBuilderInterface $errorResponseBuilder;

    /**
     * @var \Spryker\Glue\ServicePointsBackendApi\Processor\Mapper\ServicePointAddressMapperInterface
     */
    protected ServicePointAddressMapperInterface $servicePointAddressMapper;

    /**
     * @var \Spryker\Glue\ServicePointsBackendApi\Processor\ResponseBuilder\ServicePointAddressResponseBuilderInterface
     */
    protected ServicePointAddressResponseBuilderInterface $servicePointAddressResponseBuilder;

    public function __construct(
        ServicePointsBackendApiToServicePointFacadeInterface $servicePointFacade,
        ErrorResponseBuilderInterface $errorResponseBuilder,
        ServicePointAddressMapperInterface $servicePointAddressMapper,
        ServicePointAddressResponseBuilderInterface $servicePointAddressResponseBuilder
    ) {
        $this->servicePointFacade = $servicePointFacade;
        $this->errorResponseBuilder = $errorResponseBuilder;
        $this->servicePointAddressMapper = $servicePointAddressMapper;
        $this->servicePointAddressResponseBuilder = $servicePointAddressResponseBuilder;
    }

    public function createServicePointAddress(GlueRequestTransfer $glueRequestTransfer): GlueResponseTransfer
    {
        /** @var \Generated\Shared\Transfer\ServicePointAddressesBackendApiAttributesTransfer|null $servicePointAddressesBackendApiAttributesTransfer */
        $servicePointAddressesBackendApiAttributesTransfer = $glueRequestTransfer->getResourceOrFail()->getAttributes();

        if (!$servicePointAddressesBackendApiAttributesTransfer) {
            return $this->errorResponseBuilder->createErrorResponseFromErrorMessage(
                ServicePointsBackendApiConfig::GLOSSARY_KEY_VALIDATION_WRONG_REQUEST_BODY,
                $glueRequestTransfer->getLocale(),
            );
        }

        $servicePointUuid = $this->getParentGlueResourceTransfer($glueRequestTransfer)->getIdOrFail();
        $servicePointTransfer = (new ServicePointTransfer())->setUuid($servicePointUuid);
        $servicePointAddressTransfer = $this->servicePointAddressMapper->mapServicePointAddressesBackendApiAttributesTransferToServicePointAddressTransfer(
            $servicePointAddressesBackendApiAttributesTransfer,
            (new ServicePointAddressTransfer())->setServicePoint($servicePointTransfer),
        );

        $servicePointAddressCollectionRequestTransfer = $this->createServicePointAddressCollectionRequestTransfer($servicePointAddressTransfer);
        $servicePointAddressCollectionResponseTransfer = $this->servicePointFacade->createServicePointAddressCollection($servicePointAddressCollectionRequestTransfer);

        $errorTransfers = $servicePointAddressCollectionResponseTransfer->getErrors();

        if ($errorTransfers->count()) {
            return $this->errorResponseBuilder->createErrorResponse(
                $errorTransfers,
                $glueRequestTransfer->getLocale(),
            );
        }

        return $this->servicePointAddressResponseBuilder->createServicePointAddressResponse(
            $servicePointAddressCollectionResponseTransfer->getServicePointAddresses(),
        );
    }

    protected function getParentGlueResourceTransfer(GlueRequestTransfer $glueRequestTransfer): GlueResourceTransfer
    {
        /** @var \ArrayObject<int, \Generated\Shared\Transfer\GlueResourceTransfer> $parentGlueResourceTransfers */
        $parentGlueResourceTransfers = $glueRequestTransfer->getParentResources();
        /** @var \Generated\Shared\Transfer\GlueResourceTransfer|null $parentGlueResourceTransfer */
        $parentGlueResourceTransfer = $parentGlueResourceTransfers->getIterator()->current();

        return $parentGlueResourceTransfer ?: new GlueResourceTransfer();
    }

    protected function createServicePointAddressCollectionRequestTransfer(
        ServicePointAddressTransfer $servicePointAddressTransfer
    ): ServicePointAddressCollectionRequestTransfer {
        return (new ServicePointAddressCollectionRequestTransfer())
            ->addServicePointAddress($servicePointAddressTransfer)
            ->setIsTransactional(true);
    }
}

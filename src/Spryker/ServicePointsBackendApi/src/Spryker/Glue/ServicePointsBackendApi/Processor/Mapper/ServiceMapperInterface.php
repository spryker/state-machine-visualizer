<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Glue\ServicePointsBackendApi\Processor\Mapper;

use Generated\Shared\Transfer\GlueRelationshipTransfer;
use Generated\Shared\Transfer\ServicesBackendApiAttributesTransfer;
use Generated\Shared\Transfer\ServicesRequestBackendApiAttributesTransfer;
use Generated\Shared\Transfer\ServiceTransfer;

interface ServiceMapperInterface
{
    public function mapServiceTransferToServicesBackendApiAttributesTransfer(
        ServiceTransfer $serviceTransfer,
        ServicesBackendApiAttributesTransfer $servicesBackendApiAttributesTransfer
    ): ServicesBackendApiAttributesTransfer;

    public function mapServicesRequestBackendApiAttributesTransferToServiceTransfer(
        ServicesRequestBackendApiAttributesTransfer $servicesRequestBackendApiAttributesTransfer,
        ServiceTransfer $serviceTransfer
    ): ServiceTransfer;

    public function mapServiceTransferToGlueRelationshipTransfer(
        ServiceTransfer $serviceTransfer,
        GlueRelationshipTransfer $glueRelationshipTransfer
    ): GlueRelationshipTransfer;
}

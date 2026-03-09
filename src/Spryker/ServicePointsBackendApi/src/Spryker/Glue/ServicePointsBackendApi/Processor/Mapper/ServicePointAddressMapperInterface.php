<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Glue\ServicePointsBackendApi\Processor\Mapper;

use Generated\Shared\Transfer\GlueRelationshipTransfer;
use Generated\Shared\Transfer\ServicePointAddressesBackendApiAttributesTransfer;
use Generated\Shared\Transfer\ServicePointAddressTransfer;

interface ServicePointAddressMapperInterface
{
    public function mapServicePointAddressTransferToServicePointAddressesBackendApiAttributesTransfer(
        ServicePointAddressTransfer $servicePointAddressTransfer,
        ServicePointAddressesBackendApiAttributesTransfer $servicePointAddressesBackendApiAttributesTransfer
    ): ServicePointAddressesBackendApiAttributesTransfer;

    public function mapServicePointAddressesBackendApiAttributesTransferToServicePointAddressTransfer(
        ServicePointAddressesBackendApiAttributesTransfer $servicePointAddressesBackendApiAttributesTransfer,
        ServicePointAddressTransfer $servicePointAddressTransfer
    ): ServicePointAddressTransfer;

    public function mapServicePointAddressTransferToGlueRelationshipTransfer(
        ServicePointAddressTransfer $servicePointAddressTransfer,
        GlueRelationshipTransfer $glueRelationshipTransfer
    ): GlueRelationshipTransfer;
}

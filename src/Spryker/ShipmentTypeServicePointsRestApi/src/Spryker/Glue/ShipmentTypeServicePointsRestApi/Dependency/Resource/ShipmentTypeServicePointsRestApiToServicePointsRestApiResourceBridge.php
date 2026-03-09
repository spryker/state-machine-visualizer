<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Glue\ShipmentTypeServicePointsRestApi\Dependency\Resource;

use Generated\Shared\Transfer\ServiceTypeResourceCollectionTransfer;
use Generated\Shared\Transfer\ServiceTypeResourceCriteriaTransfer;

class ShipmentTypeServicePointsRestApiToServicePointsRestApiResourceBridge implements ShipmentTypeServicePointsRestApiToServicePointsRestApiResourceInterface
{
    /**
     * @var \Spryker\Glue\ServicePointsRestApi\ServicePointsRestApiResourceInterface
     */
    protected $servicePointsRestApiResource;

    /**
     * @param \Spryker\Glue\ServicePointsRestApi\ServicePointsRestApiResourceInterface $servicePointsRestApiResource
     */
    public function __construct($servicePointsRestApiResource)
    {
        $this->servicePointsRestApiResource = $servicePointsRestApiResource;
    }

    public function getServiceTypeResourceCollection(
        ServiceTypeResourceCriteriaTransfer $serviceTypeResourceCriteriaTransfer
    ): ServiceTypeResourceCollectionTransfer {
        return $this->servicePointsRestApiResource->getServiceTypeResourceCollection($serviceTypeResourceCriteriaTransfer);
    }
}

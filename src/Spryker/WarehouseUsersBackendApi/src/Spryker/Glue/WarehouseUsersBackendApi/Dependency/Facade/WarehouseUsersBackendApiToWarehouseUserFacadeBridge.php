<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Glue\WarehouseUsersBackendApi\Dependency\Facade;

use Generated\Shared\Transfer\WarehouseUserAssignmentCollectionDeleteCriteriaTransfer;
use Generated\Shared\Transfer\WarehouseUserAssignmentCollectionRequestTransfer;
use Generated\Shared\Transfer\WarehouseUserAssignmentCollectionResponseTransfer;
use Generated\Shared\Transfer\WarehouseUserAssignmentCollectionTransfer;
use Generated\Shared\Transfer\WarehouseUserAssignmentCriteriaTransfer;

class WarehouseUsersBackendApiToWarehouseUserFacadeBridge implements WarehouseUsersBackendApiToWarehouseUserFacadeInterface
{
    /**
     * @var \Spryker\Zed\WarehouseUser\Business\WarehouseUserFacadeInterface
     */
    protected $warehouseUserFacade;

    /**
     * @param \Spryker\Zed\WarehouseUser\Business\WarehouseUserFacadeInterface $warehouseUserFacade
     */
    public function __construct($warehouseUserFacade)
    {
        $this->warehouseUserFacade = $warehouseUserFacade;
    }

    public function getWarehouseUserAssignmentCollection(
        WarehouseUserAssignmentCriteriaTransfer $warehouseUserAssignmentCriteriaTransfer
    ): WarehouseUserAssignmentCollectionTransfer {
        return $this->warehouseUserFacade->getWarehouseUserAssignmentCollection($warehouseUserAssignmentCriteriaTransfer);
    }

    public function createWarehouseUserAssignmentCollection(
        WarehouseUserAssignmentCollectionRequestTransfer $warehouseUserAssignmentCollectionRequestTransfer
    ): WarehouseUserAssignmentCollectionResponseTransfer {
        return $this->warehouseUserFacade->createWarehouseUserAssignmentCollection($warehouseUserAssignmentCollectionRequestTransfer);
    }

    public function updateWarehouseUserAssignmentCollection(
        WarehouseUserAssignmentCollectionRequestTransfer $warehouseUserAssignmentCollectionRequestTransfer
    ): WarehouseUserAssignmentCollectionResponseTransfer {
        return $this->warehouseUserFacade->updateWarehouseUserAssignmentCollection($warehouseUserAssignmentCollectionRequestTransfer);
    }

    public function deleteWarehouseUserAssignmentCollection(
        WarehouseUserAssignmentCollectionDeleteCriteriaTransfer $warehouseUserAssignmentCollectionDeleteCriteriaTransfer
    ): WarehouseUserAssignmentCollectionResponseTransfer {
        return $this->warehouseUserFacade->deleteWarehouseUserAssignmentCollection($warehouseUserAssignmentCollectionDeleteCriteriaTransfer);
    }
}

<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Glue\WarehouseUsersBackendApi\Processor\Mapper;

use Generated\Shared\Transfer\StockTransfer;
use Generated\Shared\Transfer\WarehousesBackendApiAttributesTransfer;
use Generated\Shared\Transfer\WarehouseUserAssignmentsBackendApiAttributesTransfer;
use Generated\Shared\Transfer\WarehouseUserAssignmentTransfer;

class WarehouseUserAssignmentMapper implements WarehouseUserAssignmentMapperInterface
{
    public function mapWarehouseUserAssignmentTransferToWarehouseUserAssignmentsBackendApiAttributesTransfer(
        WarehouseUserAssignmentTransfer $warehouseUserAssignmentTransfer,
        WarehouseUserAssignmentsBackendApiAttributesTransfer $warehouseUserAssignmentsBackendApiAttributesTransfer
    ): WarehouseUserAssignmentsBackendApiAttributesTransfer {
        $warehouseUserAssignmentsBackendApiAttributesTransfer->fromArray($warehouseUserAssignmentTransfer->toArray(), true);
        $warehouseUserAssignmentsBackendApiAttributesTransfer->setWarehouse(
            $this->mapStockTransferToWarehousesBackendApiAttributesTransfer(
                $warehouseUserAssignmentTransfer->getWarehouseOrFail(),
                new WarehousesBackendApiAttributesTransfer(),
            ),
        );

        return $warehouseUserAssignmentsBackendApiAttributesTransfer;
    }

    public function mapWarehouseUserAssignmentsBackendApiAttributesTransferToWarehouseUserAssignmentTransfer(
        WarehouseUserAssignmentsBackendApiAttributesTransfer $warehouseUserAssignmentsBackendApiAttributesTransfer,
        WarehouseUserAssignmentTransfer $warehouseUserAssignmentTransfer
    ): WarehouseUserAssignmentTransfer {
        $stockTransfer = $warehouseUserAssignmentTransfer->getWarehouse();
        if ($warehouseUserAssignmentsBackendApiAttributesTransfer->getWarehouse()) {
            $stockTransfer = $this->mapWarehousesBackendApiAttributesTransferToStockTransfer(
                $warehouseUserAssignmentsBackendApiAttributesTransfer->getWarehouseOrFail(),
                $stockTransfer ?? new StockTransfer(),
            );
        }
        $warehouseUserAssignmentTransfer->fromArray($warehouseUserAssignmentsBackendApiAttributesTransfer->modifiedToArray(), true);

        return $warehouseUserAssignmentTransfer->setWarehouse($stockTransfer);
    }

    protected function mapStockTransferToWarehousesBackendApiAttributesTransfer(
        StockTransfer $stockTransfer,
        WarehousesBackendApiAttributesTransfer $warehousesBackendApiAttributesTransfer
    ): WarehousesBackendApiAttributesTransfer {
        return $warehousesBackendApiAttributesTransfer->fromArray($stockTransfer->toArray(), true);
    }

    protected function mapWarehousesBackendApiAttributesTransferToStockTransfer(
        WarehousesBackendApiAttributesTransfer $warehousesBackendApiAttributesTransfer,
        StockTransfer $stockTransfer
    ): StockTransfer {
        return $stockTransfer->fromArray($warehousesBackendApiAttributesTransfer->modifiedToArray(), true);
    }
}

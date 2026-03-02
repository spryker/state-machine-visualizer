<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\SalesReclamation\Persistence\Propel\Mapper;

use Generated\Shared\Transfer\ItemTransfer;
use Generated\Shared\Transfer\OrderTransfer;
use Generated\Shared\Transfer\ReclamationItemTransfer;
use Generated\Shared\Transfer\ReclamationTransfer;
use Orm\Zed\SalesReclamation\Persistence\SpySalesReclamation;
use Orm\Zed\SalesReclamation\Persistence\SpySalesReclamationItem;

class SalesReclamationMapper implements SalesReclamationMapperInterface
{
    public function mapReclamationTransferToEntity(
        ReclamationTransfer $reclamationTransfer,
        SpySalesReclamation $salesReclamationEntity
    ): SpySalesReclamation {
        $salesReclamationEntity->fromArray($reclamationTransfer->toArray());
        $salesReclamationEntity->setNew($this->isReclamationNew($reclamationTransfer));

        $orderTransfer = $reclamationTransfer->getOrder();

        if ($orderTransfer && $orderTransfer->getIdSalesOrder()) {
            $salesReclamationEntity->setFkSalesOrder($orderTransfer->getIdSalesOrder());
        }

        return $salesReclamationEntity;
    }

    public function mapReclamationEntityToTransfer(
        SpySalesReclamation $reclamationEntity,
        ReclamationTransfer $reclamationTransfer
    ): ReclamationTransfer {
        $orderTransfer = new OrderTransfer();
        /** @var array<string, mixed> $orderData */
        $orderData = $reclamationEntity->getOrder()->toArray();
        $orderTransfer->fromArray($orderData, true);

        $reclamationTransfer
            ->fromArray($reclamationEntity->toArray(), true)
            ->setOrder($orderTransfer);

        $reclamationTransfer = $this->addReclamationItemsToReclamationTransfer($reclamationEntity, $reclamationTransfer);

        return $reclamationTransfer;
    }

    public function mapReclamationItemTransferToEntity(
        ReclamationItemTransfer $reclamationItemTransfer,
        SpySalesReclamationItem $salesReclamationItemEntity
    ): SpySalesReclamationItem {
        $salesReclamationItemEntity->fromArray($reclamationItemTransfer->toArray());
        $salesReclamationItemEntity->setNew($this->isReclamationItemNew($reclamationItemTransfer));

        $itemTransfer = $reclamationItemTransfer->getOrderItem();

        if ($itemTransfer && $itemTransfer->getIdSalesOrderItem()) {
            $salesReclamationItemEntity->setFkSalesOrderItem($itemTransfer->getIdSalesOrderItem());
        }

        return $salesReclamationItemEntity;
    }

    public function mapReclamationItemEntityToTransfer(
        SpySalesReclamationItem $reclamationItemEntity,
        ReclamationItemTransfer $reclamationItemTransfer
    ): ReclamationItemTransfer {
        $reclamationItemTransfer->fromArray($reclamationItemEntity->toArray(), true);

        $orderTransfer = new ItemTransfer();
        $orderTransfer->fromArray($reclamationItemEntity->getOrderItem()->toArray(), true);

        $reclamationItemTransfer->setOrderItem($orderTransfer);

        return $reclamationItemTransfer;
    }

    protected function isReclamationNew(ReclamationTransfer $reclamationTransfer): bool
    {
        return $reclamationTransfer->getIdSalesReclamation() === null;
    }

    protected function isReclamationItemNew(ReclamationItemTransfer $reclamationItemTransfer): bool
    {
        return $reclamationItemTransfer->getIdSalesReclamationItem() === null;
    }

    protected function addReclamationItemsToReclamationTransfer(
        SpySalesReclamation $salesReclamationEntity,
        ReclamationTransfer $reclamationTransfer
    ): ReclamationTransfer {
        $salesReclamationItemEntities = $salesReclamationEntity->getSpySalesReclamationItems();

        foreach ($salesReclamationItemEntities as $salesReclamationItemEntity) {
            $reclamationItemTransfer = $this->mapReclamationItemEntityToTransfer($salesReclamationItemEntity, new ReclamationItemTransfer());
            $reclamationTransfer->addReclamationItem($reclamationItemTransfer);
        }

        return $reclamationTransfer;
    }
}

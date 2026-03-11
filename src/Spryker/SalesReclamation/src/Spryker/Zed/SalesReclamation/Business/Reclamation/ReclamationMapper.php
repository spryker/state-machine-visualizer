<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\SalesReclamation\Business\Reclamation;

use ArrayObject;
use Generated\Shared\Transfer\OrderTransfer;
use Generated\Shared\Transfer\ReclamationItemTransfer;
use Generated\Shared\Transfer\ReclamationTransfer;

class ReclamationMapper implements ReclamationMapperInterface
{
    public function mapOrderTransferToReclamationTransfer(
        OrderTransfer $orderTransfer,
        ReclamationTransfer $reclamationTransfer
    ): ReclamationTransfer {
        $orderTransfer->requireItems();

        $reclamationTransfer->setOrder($orderTransfer);
        $reclamationTransfer->setCustomerName($this->getCustomerNameFromOrder($orderTransfer));
        $reclamationTransfer->setCustomerReference($orderTransfer->getCustomerReference());
        $reclamationTransfer->setCustomerEmail($orderTransfer->getEmail());

        /** @var \ArrayObject<int, \Generated\Shared\Transfer\ReclamationItemTransfer> $reclamationItems */
        $reclamationItems = new ArrayObject();
        $orderItems = $this->mapOrderItemsToReclamationItems($orderTransfer->getItems(), $reclamationItems);
        $reclamationTransfer->setReclamationItems($orderItems);

        return $reclamationTransfer;
    }

    /**
     * @param \ArrayObject<int, \Generated\Shared\Transfer\ItemTransfer> $orderItems
     * @param \ArrayObject<int, \Generated\Shared\Transfer\ReclamationItemTransfer> $reclamationItems
     *
     * @return \ArrayObject<int, \Generated\Shared\Transfer\ReclamationItemTransfer>
     */
    protected function mapOrderItemsToReclamationItems(
        ArrayObject $orderItems,
        ArrayObject $reclamationItems
    ): ArrayObject {
        foreach ($orderItems as $itemTransfer) {
            $reclamationItemTransfer = new ReclamationItemTransfer();
            $reclamationItemTransfer->setOrderItem($itemTransfer);
            $reclamationItems->append($reclamationItemTransfer);
        }

        return $reclamationItems;
    }

    protected function getCustomerNameFromOrder(OrderTransfer $orderTransfer): string
    {
        $salutation = $orderTransfer->getSalutation();

        return sprintf(
            '%s%s %s',
            $salutation ? $salutation . ' ' : '',
            $orderTransfer->getFirstName(),
            $orderTransfer->getLastName(),
        );
    }
}

<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\SalesOrderAmendmentOms\Dependency\Facade;

use Generated\Shared\Transfer\OmsOrderItemStateTransfer;
use Generated\Shared\Transfer\OrderTransfer;
use Generated\Shared\Transfer\ReservationRequestTransfer;

interface SalesOrderAmendmentOmsToOmsFacadeInterface
{
    /**
     * @param string $eventId
     * @param list<int> $orderItemIds
     * @param array<string, mixed> $data
     *
     * @return array<mixed>|null
     */
    public function triggerEventForOrderItems(string $eventId, array $orderItemIds, array $data = []): ?array;

    public function areOrderItemsSatisfiedByFlag(OrderTransfer $orderTransfer, string $flag): bool;

    public function getOmsOrderItemState(string $stateName): OmsOrderItemStateTransfer;

    public function updateReservation(ReservationRequestTransfer $reservationRequestTransfer): void;
}

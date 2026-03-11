<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\ProductOfferAvailability\Helper\Plugin;

use Generated\Shared\Transfer\ReservationRequestTransfer;
use Generated\Shared\Transfer\ReservationResponseTransfer;
use Spryker\DecimalObject\Decimal;

class ProductOfferOmsReservationReaderStrategyPluginForTesting
{
    /**
     * @var int
     */
    private int $quantityToReturn;

    public function __construct(int $quantityToReturn)
    {
        $this->quantityToReturn = $quantityToReturn;
    }

    public function isApplicable(ReservationRequestTransfer $reservationRequestTransfer): bool
    {
        return $reservationRequestTransfer->getProductOfferReference() !== null;
    }

    public function getReservationQuantity(ReservationRequestTransfer $reservationRequestTransfer): ReservationResponseTransfer
    {
        return (new ReservationResponseTransfer())->setReservationQuantity(new Decimal($this->quantityToReturn));
    }
}

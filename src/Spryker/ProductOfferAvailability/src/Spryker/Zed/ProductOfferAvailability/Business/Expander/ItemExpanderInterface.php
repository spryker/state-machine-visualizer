<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductOfferAvailability\Business\Expander;

use Generated\Shared\Transfer\CalculableObjectTransfer;
use Generated\Shared\Transfer\OrderTransfer;

interface ItemExpanderInterface
{
    public function expandOrderItemsWithMerchantStockAddressSplitByStockAvailability(OrderTransfer $orderTransfer): OrderTransfer;

    public function expandCalculableObjectItemsWithMerchantStockAddressSplitByStockAvailability(
        CalculableObjectTransfer $quoteTransfer
    ): CalculableObjectTransfer;
}

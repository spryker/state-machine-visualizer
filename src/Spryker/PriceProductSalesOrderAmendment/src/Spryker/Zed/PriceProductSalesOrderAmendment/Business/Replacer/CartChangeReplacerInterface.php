<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\PriceProductSalesOrderAmendment\Business\Replacer;

use Generated\Shared\Transfer\CartChangeTransfer;

interface CartChangeReplacerInterface
{
    public function replaceOriginalSalesOrderItemPrices(CartChangeTransfer $cartChangeTransfer): CartChangeTransfer;
}

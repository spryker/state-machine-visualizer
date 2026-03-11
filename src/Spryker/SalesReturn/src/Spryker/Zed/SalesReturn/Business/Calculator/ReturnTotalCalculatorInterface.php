<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\SalesReturn\Business\Calculator;

use Generated\Shared\Transfer\ReturnTotalsTransfer;
use Generated\Shared\Transfer\ReturnTransfer;

interface ReturnTotalCalculatorInterface
{
    public function calculateReturnTotals(ReturnTransfer $returnTransfer): ReturnTotalsTransfer;
}

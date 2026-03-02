<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\DiscountCalculationConnector\Business\Calculator;

use Generated\Shared\Transfer\CalculableObjectTransfer;

interface DiscountCalculatorInterface
{
    public function recalculate(CalculableObjectTransfer $calculableObjectTransfer): CalculableObjectTransfer;
}

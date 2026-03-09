<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\MerchantCommission\Dependency\Facade;

use Generated\Shared\Transfer\MoneyTransfer;

interface MerchantCommissionToMoneyFacadeInterface
{
    public function fromInteger(int $amount, ?string $isoCode = null): MoneyTransfer;

    public function formatWithSymbol(MoneyTransfer $moneyTransfer): string;

    public function convertIntegerToDecimal(int $value): float;

    public function convertDecimalToInteger(float $value): int;
}

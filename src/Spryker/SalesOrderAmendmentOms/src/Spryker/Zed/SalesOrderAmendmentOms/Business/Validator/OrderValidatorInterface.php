<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\SalesOrderAmendmentOms\Business\Validator;

interface OrderValidatorInterface
{
    public function validateIsOrderAmendable(string $orderReference): bool;

    public function validateIsOrderBeingAmended(string $orderReference): bool;
}

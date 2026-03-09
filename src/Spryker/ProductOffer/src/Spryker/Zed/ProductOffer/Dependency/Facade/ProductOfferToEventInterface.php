<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductOffer\Dependency\Facade;

use Spryker\Shared\Kernel\Transfer\TransferInterface;

interface ProductOfferToEventInterface
{
    public function trigger(string $eventName, TransferInterface $transfer): void;
}

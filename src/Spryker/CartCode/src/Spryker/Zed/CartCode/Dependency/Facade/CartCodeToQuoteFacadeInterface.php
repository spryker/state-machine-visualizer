<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\CartCode\Dependency\Facade;

use Generated\Shared\Transfer\QuoteTransfer;

interface CartCodeToQuoteFacadeInterface
{
    public function isQuoteLocked(QuoteTransfer $quoteTransfer): bool;
}

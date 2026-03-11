<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\SalesOrderAmendmentOms\Business\Processor;

use Generated\Shared\Transfer\CartReorderTransfer;
use Generated\Shared\Transfer\QuoteTransfer;

interface OrderAmendmentProcessorInterface
{
    public function startOrderAmendment(CartReorderTransfer $cartReorderTransfer): void;

    public function cancelOrderAmendment(QuoteTransfer $quoteTransfer): void;

    public function finishOrderAmendment(QuoteTransfer $quoteTransfer): void;

    public function startOrderAmendmentDraft(QuoteTransfer $quoteTransfer): void;
}

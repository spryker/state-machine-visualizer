<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\SalesOrderAmendmentOms\Business\Processor;

use Generated\Shared\Transfer\CartReorderTransfer;
use Generated\Shared\Transfer\QuoteTransfer;
use Spryker\Zed\SalesOrderAmendmentOms\Business\Triggerer\OmsEventTriggererInterface;

class OrderAmendmentProcessor implements OrderAmendmentProcessorInterface
{
    public function __construct(protected OmsEventTriggererInterface $omsEventTriggerer)
    {
    }

    public function startOrderAmendment(CartReorderTransfer $cartReorderTransfer): void
    {
        if ($cartReorderTransfer->getQuoteOrFail()->getAmendmentOrderReference() === null) {
            return;
        }

        $this->omsEventTriggerer->triggerStartOrderAmendmentEvent($cartReorderTransfer->getQuoteOrFail());
    }

    public function cancelOrderAmendment(QuoteTransfer $quoteTransfer): void
    {
        if ($quoteTransfer->getAmendmentOrderReference() === null) {
            return;
        }

        $this->omsEventTriggerer->triggerCancelOrderAmendmentEvent($quoteTransfer);
    }

    public function finishOrderAmendment(QuoteTransfer $quoteTransfer): void
    {
        if ($quoteTransfer->getAmendmentOrderReference() === null) {
            return;
        }

        $this->omsEventTriggerer->triggerFinishSalesOrderAmendmentEvent($quoteTransfer);
    }

    public function startOrderAmendmentDraft(QuoteTransfer $quoteTransfer): void
    {
        if ($quoteTransfer->getAmendmentOrderReference() === null) {
            return;
        }

        $this->omsEventTriggerer->triggerStartOrderAmendmentDraftEvent($quoteTransfer);
    }
}

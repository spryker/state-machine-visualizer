<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\PaymentCartConnector\Business\Remover;

use Generated\Shared\Transfer\CartChangeTransfer;
use Generated\Shared\Transfer\QuoteTransfer;

interface QuotePaymentRemoverInterface
{
    public function removeQuotePayment(QuoteTransfer $quoteTransfer): QuoteTransfer;

    public function removeQuotePaymentOnCartChange(CartChangeTransfer $cartChangeTransfer): CartChangeTransfer;
}

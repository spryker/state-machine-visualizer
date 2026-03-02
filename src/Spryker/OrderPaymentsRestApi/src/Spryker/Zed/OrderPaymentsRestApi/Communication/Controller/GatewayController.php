<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\OrderPaymentsRestApi\Communication\Controller;

use Generated\Shared\Transfer\UpdateOrderPaymentRequestTransfer;
use Generated\Shared\Transfer\UpdateOrderPaymentResponseTransfer;
use Spryker\Zed\Kernel\Communication\Controller\AbstractGatewayController;

/**
 * @method \Spryker\Zed\OrderPaymentsRestApi\Business\OrderPaymentsRestApiFacadeInterface getFacade()
 */
class GatewayController extends AbstractGatewayController
{
    public function updateOrderPaymentAction(
        UpdateOrderPaymentRequestTransfer $updateOrderPaymentRequestTransfer
    ): UpdateOrderPaymentResponseTransfer {
        return $this->getFacade()->updateOrderPayment($updateOrderPaymentRequestTransfer);
    }
}

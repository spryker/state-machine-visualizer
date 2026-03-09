<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\TestifyAsyncApi\Business\Codeception\Helper;

/**
 * Use this interface on a helper that is used for messages that will be sent by this application.
 */
interface SendHelperInterface
{
    public function setUpMessageBroker(): void;

    public function preSendMessage(): void;

    public function sendMessage(): void;

    public function postSendMessage(): void;
}

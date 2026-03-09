<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Client\OauthCustomerValidation\Dependency\Service;

use Generated\Shared\Transfer\OauthAccessTokenDataTransfer;

interface OauthCustomerValidationToOauthServiceInterface
{
    public function extractAccessTokenData(string $accessToken): OauthAccessTokenDataTransfer;
}

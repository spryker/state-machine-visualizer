<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\OauthClient\Business\Cache;

use Generated\Shared\Transfer\AccessTokenRequestTransfer;
use Generated\Shared\Transfer\AccessTokenResponseTransfer;

interface AccessTokenCacheInterface
{
    public function get(AccessTokenRequestTransfer $accessTokenRequestTransfer): AccessTokenResponseTransfer;

    public function set(
        AccessTokenRequestTransfer $accessTokenRequestTransfer,
        AccessTokenResponseTransfer $accessTokenResponseTransfer
    ): void;
}

<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\OauthWarehouseUser\Business\Checker;

use Generated\Shared\Transfer\AuthorizationRequestTransfer;

interface WarehouseUserTypeOauthScopeAuthorizationCheckerInterface
{
    public function authorize(AuthorizationRequestTransfer $authorizationRequestTransfer): bool;
}

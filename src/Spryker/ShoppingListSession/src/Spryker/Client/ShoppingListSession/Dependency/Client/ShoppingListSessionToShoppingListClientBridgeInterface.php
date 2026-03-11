<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Client\ShoppingListSession\Dependency\Client;

use Generated\Shared\Transfer\ShoppingListCollectionTransfer;

interface ShoppingListSessionToShoppingListClientBridgeInterface
{
    public function getCustomerShoppingListCollection(): ShoppingListCollectionTransfer;

    public function updateCustomerPermission(): void;
}

<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Client\ShoppingListStorage\OutdateChecker;

use Generated\Shared\Transfer\ShoppingListSessionTransfer;

interface ShoppingListCollectionOutdateCheckerInterface
{
    public function isShoppingListCollectionOutdated(ShoppingListSessionTransfer $shoppingListSession): bool;
}

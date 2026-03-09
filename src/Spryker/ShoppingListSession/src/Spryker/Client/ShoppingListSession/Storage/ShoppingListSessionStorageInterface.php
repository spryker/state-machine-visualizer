<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Client\ShoppingListSession\Storage;

use Generated\Shared\Transfer\ShoppingListSessionTransfer;

interface ShoppingListSessionStorageInterface
{
    public function setShoppingListCollection(ShoppingListSessionTransfer $shoppingListSessionTransfer): void;

    public function findShoppingListCollection(): ?ShoppingListSessionTransfer;

    public function removeShoppingListCollection(): void;
}

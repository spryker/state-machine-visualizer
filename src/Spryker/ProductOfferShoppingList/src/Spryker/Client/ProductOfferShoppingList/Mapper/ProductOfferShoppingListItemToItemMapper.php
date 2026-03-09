<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Spryker Marketplace License Agreement. See LICENSE file.
 */

namespace Spryker\Client\ProductOfferShoppingList\Mapper;

use Generated\Shared\Transfer\ItemTransfer;
use Generated\Shared\Transfer\ShoppingListItemTransfer;

class ProductOfferShoppingListItemToItemMapper implements ProductOfferShoppingListItemToItemMapperInterface
{
    public function map(ShoppingListItemTransfer $shoppingListItemTransfer, ItemTransfer $itemTransfer): ItemTransfer
    {
        if ($shoppingListItemTransfer->getProductOfferReference()) {
            $itemTransfer->setProductOfferReference($shoppingListItemTransfer->getProductOfferReference());
        }

        return $itemTransfer;
    }
}

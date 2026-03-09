<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationWishlist\Business\Expander;

use Generated\Shared\Transfer\WishlistItemTransfer;
use Generated\Shared\Transfer\WishlistTransfer;

interface ProductConfigurationWishlistItemExpanderInterface
{
    public function expandWishlistItemWithProductConfigurationData(WishlistItemTransfer $wishlistItemTransfer): WishlistItemTransfer;

    public function expandWishlistItemWithProductConfiguration(WishlistItemTransfer $wishlistItemTransfer): WishlistItemTransfer;

    public function expandWishlistItemCollectionWithProductConfiguration(WishlistTransfer $wishlistTransfer): WishlistTransfer;
}

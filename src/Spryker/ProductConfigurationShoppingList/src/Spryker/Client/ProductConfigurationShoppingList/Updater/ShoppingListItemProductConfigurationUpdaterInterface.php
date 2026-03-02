<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Client\ProductConfigurationShoppingList\Updater;

use Generated\Shared\Transfer\ProductConfiguratorResponseProcessorResponseTransfer;

interface ShoppingListItemProductConfigurationUpdaterInterface
{
    public function updateShoppingListItemProductConfiguration(
        ProductConfiguratorResponseProcessorResponseTransfer $productConfiguratorResponseProcessorResponseTransfer
    ): ProductConfiguratorResponseProcessorResponseTransfer;
}

<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductBundleStorage\Persistence;

use Generated\Shared\Transfer\ProductBundleStorageTransfer;

interface ProductBundleStorageEntityManagerInterface
{
    public function saveProductBundleStorage(ProductBundleStorageTransfer $productBundleStorageTransfer): void;

    /**
     * @param array<int> $productConcreteIds
     *
     * @return void
     */
    public function deleteProductBundleStorageEntities(array $productConcreteIds): void;
}

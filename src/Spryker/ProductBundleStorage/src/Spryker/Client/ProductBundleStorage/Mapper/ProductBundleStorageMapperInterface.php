<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Client\ProductBundleStorage\Mapper;

use Generated\Shared\Transfer\ProductForProductBundleStorageTransfer;
use Generated\Shared\Transfer\ProductViewTransfer;

interface ProductBundleStorageMapperInterface
{
    public function mapProductViewTransferToProductForProductBundleStorageTransfer(
        ProductViewTransfer $productConcreteViewTransfer,
        ProductForProductBundleStorageTransfer $productForProductBundleStorageTransfer
    ): ProductForProductBundleStorageTransfer;
}

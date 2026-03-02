<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Client\ProductBundleStorage\Expander;

use Generated\Shared\Transfer\ProductViewTransfer;

interface ProductViewProductBundleExpanderInterface
{
    public function expandProductViewTransfer(ProductViewTransfer $productViewTransfer, array $productData, string $localeName): ProductViewTransfer;
}

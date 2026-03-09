<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerShop\Yves\ProductConfiguratorGatewayPage\Mapper;

use Generated\Shared\Transfer\ProductConfigurationInstanceTransfer;
use Generated\Shared\Transfer\ProductConfiguratorRequestTransfer;

class ProductConfiguratorRequestMapper implements ProductConfiguratorRequestMapperInterface
{
    public function mapProductConfigurationInstanceTransferToProductConfiguratorRequestTransfer(
        ProductConfigurationInstanceTransfer $configurationInstanceTransfer,
        ProductConfiguratorRequestTransfer $productConfiguratorRequestTransfer
    ): ProductConfiguratorRequestTransfer {
        $productConfiguratorRequestTransfer->getProductConfiguratorRequestDataOrFail()
            ->fromArray($configurationInstanceTransfer->toArray(), true);

        return $productConfiguratorRequestTransfer;
    }
}

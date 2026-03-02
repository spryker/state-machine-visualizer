<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerShop\Yves\ProductConfiguratorGatewayPage\Mapper;

use Generated\Shared\Transfer\ProductConfiguratorResponseTransfer;
use Symfony\Component\HttpFoundation\Request;

class ProductConfiguratorResponseDataMapper implements ProductConfiguratorResponseDataMapperInterface
{
    public function mapRequestToProductConfiguratorResponse(
        Request $request,
        ProductConfiguratorResponseTransfer $productConfiguratorResponseTransfer
    ): ProductConfiguratorResponseTransfer {
        return $productConfiguratorResponseTransfer
            ->fromArray($request->request->all(), true);
    }
}

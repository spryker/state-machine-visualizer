<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductOffer\Persistence;

use Generated\Shared\Transfer\ProductOfferTransfer;

interface ProductOfferEntityManagerInterface
{
    public function createProductOffer(ProductOfferTransfer $productOfferTransfer): ProductOfferTransfer;

    public function updateProductOffer(ProductOfferTransfer $productOfferTransfer): ProductOfferTransfer;

    public function createProductOfferStores(ProductOfferTransfer $productOfferTransfer): ProductOfferTransfer;

    public function deleteProductOfferStores(int $idProductOffer, array $storeIds): void;
}

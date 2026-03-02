<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductDiscontinued\Business\WishlistCheck;

use Generated\Shared\Transfer\WishlistItemTransfer;
use Generated\Shared\Transfer\WishlistPreAddItemCheckResponseTransfer;
use Generated\Shared\Transfer\WishlistPreUpdateItemCheckResponseTransfer;
use Spryker\Zed\ProductDiscontinued\Persistence\ProductDiscontinuedRepositoryInterface;

class WishlistAddItemPreCheck implements WishlistAddItemPreCheckInterface
{
    /**
     * @var \Spryker\Zed\ProductDiscontinued\Persistence\ProductDiscontinuedRepositoryInterface
     */
    protected $productDiscontinuedRepository;

    public function __construct(ProductDiscontinuedRepositoryInterface $productDiscontinuedRepository)
    {
        $this->productDiscontinuedRepository = $productDiscontinuedRepository;
    }

    public function checkWishlistItemProductIsNotDiscontinued(WishlistItemTransfer $wishlistItemTransfer): WishlistPreAddItemCheckResponseTransfer
    {
        $cartPreCheckResponseTransfer = new WishlistPreAddItemCheckResponseTransfer();
        $cartPreCheckResponseTransfer->setIsSuccess(true);

        if ($this->isProductDiscontinued($wishlistItemTransfer->getSku())) {
            $cartPreCheckResponseTransfer->setIsSuccess(false);
        }

        return $cartPreCheckResponseTransfer;
    }

    public function checkUpdateWishlistItemProductIsNotDiscontinued(
        WishlistItemTransfer $wishlistItemTransfer
    ): WishlistPreUpdateItemCheckResponseTransfer {
        return (new WishlistPreUpdateItemCheckResponseTransfer())
            ->setIsSuccess(!$this->isProductDiscontinued($wishlistItemTransfer->getSku()));
    }

    protected function isProductDiscontinued(string $sku): bool
    {
        return in_array(
            $sku,
            $this->productDiscontinuedRepository->getDiscontinuedProductSkus([$sku]),
            true,
        );
    }
}

<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductOfferAvailability\Business;

use Spryker\Zed\Kernel\Business\AbstractBusinessFactory;
use Spryker\Zed\ProductOfferAvailability\Business\Availability\ProductOfferAvailabilityProvider;
use Spryker\Zed\ProductOfferAvailability\Business\Availability\ProductOfferAvailabilityProviderInterface;
use Spryker\Zed\ProductOfferAvailability\Business\Expander\ItemExpander;
use Spryker\Zed\ProductOfferAvailability\Business\Expander\ItemExpanderInterface;
use Spryker\Zed\ProductOfferAvailability\Dependency\Facade\ProductOfferAvailabilityToOmsFacadeInterface;
use Spryker\Zed\ProductOfferAvailability\Dependency\Facade\ProductOfferAvailabilityToProductOfferFacadeInterface;
use Spryker\Zed\ProductOfferAvailability\Dependency\Facade\ProductOfferAvailabilityToProductOfferStockFacadeInterface;
use Spryker\Zed\ProductOfferAvailability\ProductOfferAvailabilityDependencyProvider;

/**
 * @method \Spryker\Zed\ProductOfferAvailability\ProductOfferAvailabilityConfig getConfig()
 */
class ProductOfferAvailabilityBusinessFactory extends AbstractBusinessFactory
{
    public function getOmsFacade(): ProductOfferAvailabilityToOmsFacadeInterface
    {
        return $this->getProvidedDependency(ProductOfferAvailabilityDependencyProvider::FACADE_OMS);
    }

    public function getProductOfferStockFacade(): ProductOfferAvailabilityToProductOfferStockFacadeInterface
    {
        return $this->getProvidedDependency(ProductOfferAvailabilityDependencyProvider::FACADE_PRODUCT_OFFER_STOCK);
    }

    public function getProductOfferFacade(): ProductOfferAvailabilityToProductOfferFacadeInterface
    {
        return $this->getProvidedDependency(ProductOfferAvailabilityDependencyProvider::FACADE_PRODUCT_OFFER);
    }

    public function createProductOfferAvailabilityProvider(): ProductOfferAvailabilityProviderInterface
    {
        return new ProductOfferAvailabilityProvider(
            $this->getOmsFacade(),
            $this->getProductOfferStockFacade(),
            $this->getProductOfferFacade(),
        );
    }

    public function createItemExpander(): ItemExpanderInterface
    {
        return new ItemExpander(
            $this->getOmsFacade(),
            $this->getProductOfferStockFacade(),
        );
    }
}

<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Client\ProductConfigurationPersistentCart;

use Spryker\Client\Kernel\AbstractFactory;
use Spryker\Client\ProductConfigurationPersistentCart\Dependency\Client\ProductConfigurationPersistentCartToProductConfigurationStorageClientInterface;
use Spryker\Client\ProductConfigurationPersistentCart\Expander\ProductConfigurationInstanceCartChangeExpander;
use Spryker\Client\ProductConfigurationPersistentCart\Expander\ProductConfigurationInstanceCartChangeExpanderInterface;

class ProductConfigurationPersistentCartFactory extends AbstractFactory
{
    public function createProductConfigurationInstanceCartChangeExpander(): ProductConfigurationInstanceCartChangeExpanderInterface
    {
        return new ProductConfigurationInstanceCartChangeExpander(
            $this->getProductConfigurationStorageClient(),
        );
    }

    public function getProductConfigurationStorageClient(): ProductConfigurationPersistentCartToProductConfigurationStorageClientInterface
    {
        return $this->getProvidedDependency(ProductConfigurationPersistentCartDependencyProvider::CLIENT_PRODUCT_CONFIGURATION_STORAGE);
    }
}

<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationShoppingList\Business;

use Spryker\Zed\Kernel\Business\AbstractBusinessFactory;
use Spryker\Zed\ProductConfigurationShoppingList\Business\Checker\ProductConfigurationChecker;
use Spryker\Zed\ProductConfigurationShoppingList\Business\Checker\ProductConfigurationCheckerInterface;
use Spryker\Zed\ProductConfigurationShoppingList\Business\Expander\ProductConfigurationExpander;
use Spryker\Zed\ProductConfigurationShoppingList\Business\Expander\ProductConfigurationExpanderInterface;
use Spryker\Zed\ProductConfigurationShoppingList\Business\Replicator\ProductConfigurationReplicator;
use Spryker\Zed\ProductConfigurationShoppingList\Business\Replicator\ProductConfigurationReplicatorInterface;
use Spryker\Zed\ProductConfigurationShoppingList\Business\Writer\ProductConfigurationWriter;
use Spryker\Zed\ProductConfigurationShoppingList\Business\Writer\ProductConfigurationWriterInterface;
use Spryker\Zed\ProductConfigurationShoppingList\Dependency\Facade\ProductConfigurationShoppingListToProductConfigurationFacadeInterface;
use Spryker\Zed\ProductConfigurationShoppingList\Dependency\Service\ProductConfigurationShoppingListToUtilEncodingServiceInterface;
use Spryker\Zed\ProductConfigurationShoppingList\ProductConfigurationShoppingListDependencyProvider;

/**
 * @method \Spryker\Zed\ProductConfigurationShoppingList\ProductConfigurationShoppingListConfig getConfig()
 * @method \Spryker\Zed\ProductConfigurationShoppingList\Persistence\ProductConfigurationShoppingListEntityManagerInterface getEntityManager()
 */
class ProductConfigurationShoppingListBusinessFactory extends AbstractBusinessFactory
{
    public function createProductConfigurationWriter(): ProductConfigurationWriterInterface
    {
        return new ProductConfigurationWriter(
            $this->getUtilEncodingService(),
            $this->getEntityManager(),
        );
    }

    public function createProductConfigurationReplicator(): ProductConfigurationReplicatorInterface
    {
        return new ProductConfigurationReplicator();
    }

    public function createProductConfigurationChecker(): ProductConfigurationCheckerInterface
    {
        return new ProductConfigurationChecker($this->getProductConfigurationFacade());
    }

    public function createProductConfigurationExpander(): ProductConfigurationExpanderInterface
    {
        return new ProductConfigurationExpander($this->getUtilEncodingService());
    }

    public function getProductConfigurationFacade(): ProductConfigurationShoppingListToProductConfigurationFacadeInterface
    {
        return $this->getProvidedDependency(ProductConfigurationShoppingListDependencyProvider::FACADE_PRODUCT_CONFIGURATION);
    }

    public function getUtilEncodingService(): ProductConfigurationShoppingListToUtilEncodingServiceInterface
    {
        return $this->getProvidedDependency(ProductConfigurationShoppingListDependencyProvider::SERVICE_UTIL_ENCODING);
    }
}

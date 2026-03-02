<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Client\ProductConfigurationShoppingList;

use Spryker\Client\Kernel\AbstractFactory;
use Spryker\Client\ProductConfigurationShoppingList\Adder\ProductConfigurationAdder;
use Spryker\Client\ProductConfigurationShoppingList\Adder\ProductConfigurationAdderInterface;
use Spryker\Client\ProductConfigurationShoppingList\Dependency\Client\ProductConfigurationShoppingListToCustomerClientInterface;
use Spryker\Client\ProductConfigurationShoppingList\Dependency\Client\ProductConfigurationShoppingListToProductConfigurationClientInterface;
use Spryker\Client\ProductConfigurationShoppingList\Dependency\Client\ProductConfigurationShoppingListToProductConfigurationStorageClientInterface;
use Spryker\Client\ProductConfigurationShoppingList\Dependency\Client\ProductConfigurationShoppingListToShoppingListClientInterface;
use Spryker\Client\ProductConfigurationShoppingList\Dependency\Service\ProductConfigurationShoppingListToUtilEncodingServiceInterface;
use Spryker\Client\ProductConfigurationShoppingList\Expander\ProductConfigurationExpander;
use Spryker\Client\ProductConfigurationShoppingList\Expander\ProductConfigurationExpanderInterface;
use Spryker\Client\ProductConfigurationShoppingList\Expander\ProductViewExpander;
use Spryker\Client\ProductConfigurationShoppingList\Expander\ProductViewExpanderInterface;
use Spryker\Client\ProductConfigurationShoppingList\Processor\ProductConfiguratorResponseProcessor;
use Spryker\Client\ProductConfigurationShoppingList\Processor\ProductConfiguratorResponseProcessorInterface;
use Spryker\Client\ProductConfigurationShoppingList\Replicator\ProductConfigurationReplicator;
use Spryker\Client\ProductConfigurationShoppingList\Replicator\ProductConfigurationReplicatorInterface;
use Spryker\Client\ProductConfigurationShoppingList\Resolver\ProductConfiguratorRedirectResolver;
use Spryker\Client\ProductConfigurationShoppingList\Resolver\ProductConfiguratorRedirectResolverInterface;
use Spryker\Client\ProductConfigurationShoppingList\Updater\ShoppingListItemProductConfigurationUpdater;
use Spryker\Client\ProductConfigurationShoppingList\Updater\ShoppingListItemProductConfigurationUpdaterInterface;
use Spryker\Client\ProductConfigurationShoppingList\Validator\ProductConfiguratorResponseValidator;
use Spryker\Client\ProductConfigurationShoppingList\Validator\ProductConfiguratorResponseValidatorInterface;

class ProductConfigurationShoppingListFactory extends AbstractFactory
{
    public function createProductConfiguratorRedirectResolver(): ProductConfiguratorRedirectResolverInterface
    {
        return new ProductConfiguratorRedirectResolver(
            $this->getShoppingListClient(),
            $this->getProductConfigurationClient(),
        );
    }

    public function createProductConfigurationExpander(): ProductConfigurationExpanderInterface
    {
        return new ProductConfigurationExpander(
            $this->getProductConfigurationStorageClient(),
            $this->getUtilEncodingService(),
        );
    }

    public function createProductViewExpander(): ProductViewExpanderInterface
    {
        return new ProductViewExpander();
    }

    public function createProductConfiguratorResponseValidator(): ProductConfiguratorResponseValidatorInterface
    {
        return new ProductConfiguratorResponseValidator(
            $this->getProductConfigurationClient(),
        );
    }

    public function createProductConfiguratorResponseProcessor(): ProductConfiguratorResponseProcessorInterface
    {
        return new ProductConfiguratorResponseProcessor(
            $this->getProductConfigurationClient(),
            $this->createProductConfiguratorResponseValidator(),
            $this->createShoppingListItemProductConfigurationUpdater(),
        );
    }

    public function createShoppingListItemProductConfigurationUpdater(): ShoppingListItemProductConfigurationUpdaterInterface
    {
        return new ShoppingListItemProductConfigurationUpdater(
            $this->getShoppingListClient(),
            $this->getCustomerClient(),
        );
    }

    public function createProductConfigurationAdder(): ProductConfigurationAdderInterface
    {
        return new ProductConfigurationAdder(
            $this->getProductConfigurationStorageClient(),
        );
    }

    public function createProductConfigurationReplicator(): ProductConfigurationReplicatorInterface
    {
        return new ProductConfigurationReplicator();
    }

    public function getProductConfigurationStorageClient(): ProductConfigurationShoppingListToProductConfigurationStorageClientInterface
    {
        return $this->getProvidedDependency(ProductConfigurationShoppingListDependencyProvider::CLIENT_PRODUCT_CONFIGURATION_STORAGE);
    }

    public function getShoppingListClient(): ProductConfigurationShoppingListToShoppingListClientInterface
    {
        return $this->getProvidedDependency(ProductConfigurationShoppingListDependencyProvider::CLIENT_SHOPPING_LIST);
    }

    public function getProductConfigurationClient(): ProductConfigurationShoppingListToProductConfigurationClientInterface
    {
        return $this->getProvidedDependency(ProductConfigurationShoppingListDependencyProvider::CLIENT_PRODUCT_CONFIGURATION);
    }

    public function getCustomerClient(): ProductConfigurationShoppingListToCustomerClientInterface
    {
        return $this->getProvidedDependency(ProductConfigurationShoppingListDependencyProvider::CLIENT_CUSTOMER);
    }

    public function getUtilEncodingService(): ProductConfigurationShoppingListToUtilEncodingServiceInterface
    {
        return $this->getProvidedDependency(ProductConfigurationShoppingListDependencyProvider::SERVICE_UTIL_ENCODING);
    }
}

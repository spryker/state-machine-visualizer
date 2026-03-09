<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Client\ShoppingListSession;

use Spryker\Client\Kernel\AbstractFactory;
use Spryker\Client\ShoppingListSession\Dependency\Client\ShoppingListSessionToSessionClientInterface;
use Spryker\Client\ShoppingListSession\Dependency\Client\ShoppingListSessionToShoppingListClientBridgeInterface;
use Spryker\Client\ShoppingListSession\ShoppingList\ShoppingListSessionReader;
use Spryker\Client\ShoppingListSession\ShoppingList\ShoppingListSessionReaderInterface;
use Spryker\Client\ShoppingListSession\ShoppingListSessionPluginsExecutor\ShoppingListSessionPluginsExecutor;
use Spryker\Client\ShoppingListSession\ShoppingListSessionPluginsExecutor\ShoppingListSessionPluginsExecutorInterface;
use Spryker\Client\ShoppingListSession\Storage\ShoppingListSessionSessionStorage;
use Spryker\Client\ShoppingListSession\Storage\ShoppingListSessionStorageInterface;

class ShoppingListSessionFactory extends AbstractFactory
{
    public function createShoppingListSessionStorage(): ShoppingListSessionStorageInterface
    {
        return new ShoppingListSessionSessionStorage(
            $this->getSessionClient(),
        );
    }

    public function createShoppingListSessionReader(): ShoppingListSessionReaderInterface
    {
        return new ShoppingListSessionReader(
            $this->createShoppingListSessionStorage(),
            $this->getShoppingListClient(),
            $this->createShoppingListCollectionOutdatedPluginsExecutor(),
        );
    }

    public function createShoppingListCollectionOutdatedPluginsExecutor(): ShoppingListSessionPluginsExecutorInterface
    {
        return new ShoppingListSessionPluginsExecutor(
            $this->getShoppingListCollectionOutdatedPlugins(),
        );
    }

    public function getSessionClient(): ShoppingListSessionToSessionClientInterface
    {
        return $this->getProvidedDependency(ShoppingListSessionDependencyProvider::SHOPPING_LIST_SESSION_SESSION_CLIENT);
    }

    public function getShoppingListClient(): ShoppingListSessionToShoppingListClientBridgeInterface
    {
        return $this->getProvidedDependency(ShoppingListSessionDependencyProvider::SHOPPING_LIST_SESSION_SHOPPING_LIST_CLIENT);
    }

    /**
     * @return array<\Spryker\Client\ShoppingListSessionExtension\Dependency\Plugin\ShoppingListCollectionOutdatedPluginInterface>
     */
    public function getShoppingListCollectionOutdatedPlugins(): array
    {
        return $this->getProvidedDependency(ShoppingListSessionDependencyProvider::SHOPPING_LIST_SESSION_COLLECTION_OUTDATED_PLUGINS);
    }
}

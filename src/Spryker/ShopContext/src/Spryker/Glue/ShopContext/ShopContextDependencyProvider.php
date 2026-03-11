<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Glue\ShopContext;

use Spryker\Glue\Kernel\AbstractBundleDependencyProvider;
use Spryker\Glue\Kernel\Container;

class ShopContextDependencyProvider extends AbstractBundleDependencyProvider
{
    /**
     * @var string
     */
    public const PLUGINS_SHOP_CONTEXT_EXPANDER = 'PLUGINS_SHOP_CONTEXT_EXPANDER';

    public function provideDependencies(Container $container): Container
    {
        $container = parent::provideDependencies($container);

        $container = $this->addShopContextExpanderPlugins($container);

        return $container;
    }

    protected function addShopContextExpanderPlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_SHOP_CONTEXT_EXPANDER, function () {
            return $this->getShopContextExpanderPlugins();
        });

        return $container;
    }

    /**
     * @return array<\Spryker\Shared\ShopContextExtension\Dependency\Plugin\ShopContextExpanderPluginInterface>
     */
    protected function getShopContextExpanderPlugins(): array
    {
        return [];
    }
}

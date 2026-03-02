<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\OauthWarehouseUser;

use Spryker\Zed\Kernel\AbstractBundleDependencyProvider;
use Spryker\Zed\Kernel\Container;
use Spryker\Zed\OauthWarehouseUser\Dependency\Facade\OauthWarehouseUserToUserFacadeBridge;

/**
 * @method \Spryker\Zed\OauthWarehouseUser\OauthWarehouseUserConfig getConfig()
 */
class OauthWarehouseUserDependencyProvider extends AbstractBundleDependencyProvider
{
    /**
     * @var string
     */
    public const FACADE_USER = 'FACADE_USER';

    public function provideBusinessLayerDependencies(Container $container): Container
    {
        $container = parent::provideBusinessLayerDependencies($container);

        $container = $this->addUserFacade($container);

        return $container;
    }

    protected function addUserFacade(Container $container): Container
    {
        $container->set(static::FACADE_USER, function (Container $container) {
            return new OauthWarehouseUserToUserFacadeBridge(
                $container->getLocator()->user()->facade(),
            );
        });

        return $container;
    }
}

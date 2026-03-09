<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\OauthWarehouseUser\Business;

use Spryker\Zed\Kernel\Business\AbstractBusinessFactory;
use Spryker\Zed\OauthWarehouseUser\Business\Checker\WarehouseUserTypeOauthScopeAuthorizationChecker;
use Spryker\Zed\OauthWarehouseUser\Business\Checker\WarehouseUserTypeOauthScopeAuthorizationCheckerInterface;
use Spryker\Zed\OauthWarehouseUser\Business\Provider\WarehouseUserTypeOauthScopeProvider;
use Spryker\Zed\OauthWarehouseUser\Business\Provider\WarehouseUserTypeOauthScopeProviderInterface;
use Spryker\Zed\OauthWarehouseUser\Dependency\Facade\OauthWarehouseUserToUserFacadeInterface;
use Spryker\Zed\OauthWarehouseUser\OauthWarehouseUserDependencyProvider;

/**
 * @method \Spryker\Zed\OauthWarehouseUser\OauthWarehouseUserConfig getConfig()
 */
class OauthWarehouseUserBusinessFactory extends AbstractBusinessFactory
{
    public function createWarehouseUserTypeOauthScopeProvider(): WarehouseUserTypeOauthScopeProviderInterface
    {
        return new WarehouseUserTypeOauthScopeProvider(
            $this->getUserFacade(),
            $this->getConfig(),
        );
    }

    public function createWarehouseUserTypeOauthScopeAuthorizationChecker(): WarehouseUserTypeOauthScopeAuthorizationCheckerInterface
    {
        return new WarehouseUserTypeOauthScopeAuthorizationChecker(
            $this->getConfig(),
        );
    }

    public function getUserFacade(): OauthWarehouseUserToUserFacadeInterface
    {
        return $this->getProvidedDependency(OauthWarehouseUserDependencyProvider::FACADE_USER);
    }
}

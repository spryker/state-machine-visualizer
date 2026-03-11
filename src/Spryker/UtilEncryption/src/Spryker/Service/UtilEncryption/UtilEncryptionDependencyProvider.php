<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Service\UtilEncryption;

use Spryker\Service\Kernel\AbstractBundleDependencyProvider;
use Spryker\Service\Kernel\Container;
use Spryker\Service\UtilEncryption\Dependency\Service\UtilEncryptionToUtilTextServiceBridge;

/**
 * @method \Spryker\Service\UtilEncryption\UtilEncryptionConfig getConfig()
 */
class UtilEncryptionDependencyProvider extends AbstractBundleDependencyProvider
{
    /**
     * @var string
     */
    public const SERVICE_UTIL_TEXT = 'SERVICE_UTIL_TEXT';

    public function provideServiceDependencies(Container $container): Container
    {
        $container = $this->addUtilTextService($container);

        return $container;
    }

    protected function addUtilTextService(Container $container): Container
    {
        $container->set(static::SERVICE_UTIL_TEXT, function (Container $container) {
            return new UtilEncryptionToUtilTextServiceBridge($container->getLocator()->utilText()->service());
        });

        return $container;
    }
}

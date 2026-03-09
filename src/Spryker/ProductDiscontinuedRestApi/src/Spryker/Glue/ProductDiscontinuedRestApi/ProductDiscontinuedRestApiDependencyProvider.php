<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Glue\ProductDiscontinuedRestApi;

use Spryker\Glue\Kernel\AbstractBundleDependencyProvider;
use Spryker\Glue\Kernel\Container;
use Spryker\Glue\ProductDiscontinuedRestApi\Dependency\Client\ProductDiscontinuedRestApiToProductDiscontinuedStorageClientBridge;

/**
 * @method \Spryker\Glue\ProductDiscontinuedRestApi\ProductDiscontinuedRestApiConfig getConfig()
 */
class ProductDiscontinuedRestApiDependencyProvider extends AbstractBundleDependencyProvider
{
    /**
     * @var string
     */
    public const CLIENT_PRODUCT_DISCONTINUED_STORAGE = 'CLIENT_PRODUCT_DISCONTINUED_STORAGE';

    public function provideDependencies(Container $container): Container
    {
        $container = parent::provideDependencies($container);

        $container = $this->addProductDiscontinuedStorageClient($container);

        return $container;
    }

    public function addProductDiscontinuedStorageClient(Container $container): Container
    {
        $container->set(static::CLIENT_PRODUCT_DISCONTINUED_STORAGE, function (Container $container) {
            return new ProductDiscontinuedRestApiToProductDiscontinuedStorageClientBridge(
                $container->getLocator()->productDiscontinuedStorage()->client(),
            );
        });

        return $container;
    }
}

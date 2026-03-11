<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Glue\EntityTagsRestApi;

use Spryker\Glue\EntityTagsRestApi\Dependency\Client\EntityTagsRestApiToEntityTagClientBridge;
use Spryker\Glue\Kernel\AbstractBundleDependencyProvider;
use Spryker\Glue\Kernel\Container;

/**
 * @method \Spryker\Glue\EntityTagsRestApi\EntityTagsRestApiConfig getConfig()
 */
class EntityTagsRestApiDependencyProvider extends AbstractBundleDependencyProvider
{
    /**
     * @var string
     */
    public const CLIENT_ENTITY_TAG = 'CLIENT_ENTITY_TAG';

    public function provideDependencies(Container $container): Container
    {
        $container = parent::provideDependencies($container);
        $container = $this->addEntityTagClient($container);

        return $container;
    }

    protected function addEntityTagClient(Container $container): Container
    {
        $container->set(static::CLIENT_ENTITY_TAG, function (Container $container) {
            return new EntityTagsRestApiToEntityTagClientBridge(
                $container->getLocator()->entityTag()->client(),
            );
        });

        return $container;
    }
}

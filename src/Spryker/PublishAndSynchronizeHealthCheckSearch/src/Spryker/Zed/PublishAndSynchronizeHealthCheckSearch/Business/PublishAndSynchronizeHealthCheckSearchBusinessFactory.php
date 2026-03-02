<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\PublishAndSynchronizeHealthCheckSearch\Business;

use Spryker\Zed\Kernel\Business\AbstractBusinessFactory;
use Spryker\Zed\PublishAndSynchronizeHealthCheckSearch\Business\HealthCheck\HealthCheck;
use Spryker\Zed\PublishAndSynchronizeHealthCheckSearch\Business\HealthCheck\HealthCheckInterface;
use Spryker\Zed\PublishAndSynchronizeHealthCheckSearch\Business\Writer\PublishAndSynchronizeHealthCheckSearchWriter;
use Spryker\Zed\PublishAndSynchronizeHealthCheckSearch\Business\Writer\PublishAndSynchronizeHealthCheckSearchWriterInterface;
use Spryker\Zed\PublishAndSynchronizeHealthCheckSearch\Dependency\Client\PublishAndSynchronizeHealthCheckSearchToSearchClientInterface;
use Spryker\Zed\PublishAndSynchronizeHealthCheckSearch\Dependency\Facade\PublishAndSynchronizeHealthCheckSearchToEventBehaviorFacadeInterface;
use Spryker\Zed\PublishAndSynchronizeHealthCheckSearch\PublishAndSynchronizeHealthCheckSearchDependencyProvider;

/**
 * @method \Spryker\Zed\PublishAndSynchronizeHealthCheckSearch\PublishAndSynchronizeHealthCheckSearchConfig getConfig()
 * @method \Spryker\Zed\PublishAndSynchronizeHealthCheckSearch\Persistence\PublishAndSynchronizeHealthCheckSearchRepositoryInterface getRepository()
 */
class PublishAndSynchronizeHealthCheckSearchBusinessFactory extends AbstractBusinessFactory
{
    public function createPublishAndSynchronizeHealthCheckSearchWriter(): PublishAndSynchronizeHealthCheckSearchWriterInterface
    {
        return new PublishAndSynchronizeHealthCheckSearchWriter(
            $this->getEventBehaviorFacade(),
            $this->getRepository(),
        );
    }

    public function getEventBehaviorFacade(): PublishAndSynchronizeHealthCheckSearchToEventBehaviorFacadeInterface
    {
        return $this->getProvidedDependency(PublishAndSynchronizeHealthCheckSearchDependencyProvider::FACADE_EVENT_BEHAVIOR);
    }

    public function createHealthCheck(): HealthCheckInterface
    {
        return new HealthCheck(
            $this->getSearchClient(),
            $this->getConfig(),
        );
    }

    public function getSearchClient(): PublishAndSynchronizeHealthCheckSearchToSearchClientInterface
    {
        return $this->getProvidedDependency(PublishAndSynchronizeHealthCheckSearchDependencyProvider::CLIENT_SEARCH);
    }
}

<?php

/**
 * This file is part of the Spryker Suite.
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

declare(strict_types = 1);

namespace Pyz\Zed\ProductStorage\Business;

use Pyz\Zed\ProductStorage\Business\Storage\Cte\ProductAbstractStorageMariaDbCte;
use Pyz\Zed\ProductStorage\Business\Storage\Cte\ProductAbstractStoragePostgresCte;
use Pyz\Zed\ProductStorage\Business\Storage\Cte\ProductConcreteStorageMariaDbCte;
use Pyz\Zed\ProductStorage\Business\Storage\Cte\ProductConcreteStoragePostgresCte;
use Pyz\Zed\ProductStorage\Business\Storage\Cte\ProductStorageCteStrategyInterface;
use Pyz\Zed\ProductStorage\Business\Storage\Cte\ProductStorageCteStrategyResolver;
use Pyz\Zed\ProductStorage\Business\Storage\Cte\ProductStorageCteStrategyResolverInterface;
use Pyz\Zed\ProductStorage\Business\Storage\ProductAbstractStorageWriter;
use Pyz\Zed\ProductStorage\Business\Storage\ProductConcreteStorageWriter;
use Pyz\Zed\ProductStorage\ProductStorageDependencyProvider;
use Pyz\Zed\Propel\Business\PropelFacadeInterface;
use Spryker\Client\Queue\QueueClientInterface;
use Spryker\Service\Synchronization\SynchronizationServiceInterface;
use Spryker\Zed\ProductStorage\Business\ProductStorageBusinessFactory as SprykerProductStorageBusinessFactory;
use Spryker\Zed\ProductStorage\Business\Storage\ProductAbstractStorageWriterInterface;
use Spryker\Zed\ProductStorage\Business\Storage\ProductConcreteStorageWriterInterface;

/**
 * @method \Pyz\Zed\ProductStorage\ProductStorageConfig getConfig()
 * @method \Spryker\Zed\ProductStorage\Persistence\ProductStorageQueryContainerInterface getQueryContainer()
 * @method \Spryker\Zed\ProductStorage\Persistence\ProductStorageRepositoryInterface getRepository()
 */
class ProductStorageBusinessFactory extends SprykerProductStorageBusinessFactory
{
    public function createProductAbstractStorageWriter(): ProductAbstractStorageWriterInterface
    {
        if (!$this->getConfig()->isCteEnabled()) {
            return parent::createProductAbstractStorageWriter();
        }

        return new ProductAbstractStorageWriter(
            $this->getProductFacade(),
            $this->createAttributeMap(),
            $this->getQueryContainer(),
            $this->getStoreFacade(),
            $this->getRepository(),
            $this->getConfig()->isSendingToQueue(),
            $this->getProductAbstractStorageExpanderPlugins(),
            $this->getProductAbstractStorageCollectionFilterPlugins(),
            $this->getSynchronizationService(),
            $this->getQueueClient(),
            $this->createProductAbstractStorageCteStrategyResolver()->resolve(),
        );
    }

    public function createProductAbstractStorageCteStrategyResolver(): ProductStorageCteStrategyResolverInterface
    {
        return new ProductStorageCteStrategyResolver($this->createProductAbstractStorageCteCollection(), $this->getPropelFacade());
    }

    /**
     * @return array<\Pyz\Zed\ProductStorage\Business\Storage\Cte\ProductStorageCteStrategyInterface>
     */
    public function createProductAbstractStorageCteCollection(): array
    {
        return [
            $this->createProductAbstractStoragePostgresCte(),
            $this->createProductAbstractStorageMariaDbCte(),
        ];
    }

    public function createProductAbstractStoragePostgresCte(): ProductStorageCteStrategyInterface
    {
        return new ProductAbstractStoragePostgresCte();
    }

    public function createProductAbstractStorageMariaDbCte(): ProductStorageCteStrategyInterface
    {
        return new ProductAbstractStorageMariaDbCte();
    }

    public function createProductConcreteStorageWriter(): ProductConcreteStorageWriterInterface
    {
        if (!$this->getConfig()->isCteEnabled()) {
            return parent::createProductConcreteStorageWriter();
        }

        return new ProductConcreteStorageWriter(
            $this->getProductFacade(),
            $this->getQueryContainer(),
            $this->getConfig()->isSendingToQueue(),
            $this->getProductConcreteStorageCollectionExpanderPlugins(),
            $this->getProductConcreteStorageCollectionFilterPlugins(),
            $this->getSynchronizationService(),
            $this->getQueueClient(),
            $this->createProductConcreteStorageCteStrategyResolver()->resolve(),
        );
    }

    public function createProductConcreteStorageCteStrategyResolver(): ProductStorageCteStrategyResolverInterface
    {
        return new ProductStorageCteStrategyResolver($this->createProductConcreteStorageCteCollection(), $this->getPropelFacade());
    }

    /**
     * @return array<\Pyz\Zed\ProductStorage\Business\Storage\Cte\ProductStorageCteStrategyInterface>
     */
    public function createProductConcreteStorageCteCollection(): array
    {
        return [
            $this->createProductConcreteStoragePostgresCte(),
            $this->createProductConcreteStorageMariaDbCte(),
        ];
    }

    public function createProductConcreteStoragePostgresCte(): ProductStorageCteStrategyInterface
    {
        return new ProductConcreteStoragePostgresCte();
    }

    public function createProductConcreteStorageMariaDbCte(): ProductStorageCteStrategyInterface
    {
        return new ProductConcreteStorageMariaDbCte();
    }

    public function getPropelFacade(): PropelFacadeInterface
    {
        return $this->getProvidedDependency(ProductStorageDependencyProvider::FACADE_PROPEL);
    }

    public function getSynchronizationService(): SynchronizationServiceInterface
    {
        return $this->getProvidedDependency(ProductStorageDependencyProvider::SERVICE_SYNCHRONIZATION);
    }

    public function getQueueClient(): QueueClientInterface
    {
        return $this->getProvidedDependency(ProductStorageDependencyProvider::CLIENT_QUEUE);
    }
}

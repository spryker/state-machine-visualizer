<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\SalesReclamation\Business;

use Spryker\Zed\Kernel\Business\AbstractBusinessFactory;
use Spryker\Zed\SalesReclamation\Business\Deleter\SalesReclamationItemDeleter;
use Spryker\Zed\SalesReclamation\Business\Deleter\SalesReclamationItemDeleterInterface;
use Spryker\Zed\SalesReclamation\Business\Reclamation\ReclamationMapper;
use Spryker\Zed\SalesReclamation\Business\Reclamation\ReclamationMapperInterface;
use Spryker\Zed\SalesReclamation\Business\Reclamation\ReclamationReader;
use Spryker\Zed\SalesReclamation\Business\Reclamation\ReclamationReaderInterface;
use Spryker\Zed\SalesReclamation\Business\Reclamation\ReclamationWriter;
use Spryker\Zed\SalesReclamation\Business\Reclamation\ReclamationWriterInterface;
use Spryker\Zed\SalesReclamation\Dependency\Facade\SalesReclamationToSalesFacadeInterface;
use Spryker\Zed\SalesReclamation\SalesReclamationDependencyProvider;

/**
 * @method \Spryker\Zed\SalesReclamation\SalesReclamationConfig getConfig()
 * @method \Spryker\Zed\SalesReclamation\Persistence\SalesReclamationEntityManagerInterface getEntityManager()
 * @method \Spryker\Zed\SalesReclamation\Persistence\SalesReclamationRepositoryInterface getRepository()
 */
class SalesReclamationBusinessFactory extends AbstractBusinessFactory
{
    public function createReclamationWriter(): ReclamationWriterInterface
    {
        return new ReclamationWriter($this->getEntityManager(), $this->createReclamationMapper());
    }

    public function createReclamationReader(): ReclamationReaderInterface
    {
        return new ReclamationReader($this->getRepository(), $this->getSalesFacade());
    }

    public function getSalesFacade(): SalesReclamationToSalesFacadeInterface
    {
        return $this->getProvidedDependency(SalesReclamationDependencyProvider::FACADE_SALES);
    }

    public function createReclamationMapper(): ReclamationMapperInterface
    {
        return new ReclamationMapper();
    }

    public function createSalesReclamationItemDeleter(): SalesReclamationItemDeleterInterface
    {
        return new SalesReclamationItemDeleter($this->getEntityManager());
    }
}

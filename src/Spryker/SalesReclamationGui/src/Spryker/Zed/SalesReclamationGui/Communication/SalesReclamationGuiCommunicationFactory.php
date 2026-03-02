<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\SalesReclamationGui\Communication;

use Orm\Zed\SalesReclamation\Persistence\SpySalesReclamationQuery;
use Spryker\Zed\Kernel\Communication\AbstractCommunicationFactory;
use Spryker\Zed\SalesReclamationGui\Communication\Form\CloseReclamationForm;
use Spryker\Zed\SalesReclamationGui\Communication\ReclamationItem\ReclamationItemEventsFinder;
use Spryker\Zed\SalesReclamationGui\Communication\ReclamationItem\ReclamationItemEventsFinderInterface;
use Spryker\Zed\SalesReclamationGui\Communication\Table\ReclamationTable;
use Spryker\Zed\SalesReclamationGui\Dependency\Facade\SalesReclamationGuiToOmsFacadeInterface;
use Spryker\Zed\SalesReclamationGui\Dependency\Facade\SalesReclamationGuiToSalesFacadeInterface;
use Spryker\Zed\SalesReclamationGui\Dependency\Facade\SalesReclamationGuiToSalesReclamationFacadeInterface;
use Spryker\Zed\SalesReclamationGui\Dependency\Service\SalesReclamationGuiToUtilDateTimeServiceInterface;
use Spryker\Zed\SalesReclamationGui\SalesReclamationGuiDependencyProvider;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;

/**
 * @method \Spryker\Zed\SalesReclamationGui\SalesReclamationGuiConfig getConfig()
 */
class SalesReclamationGuiCommunicationFactory extends AbstractCommunicationFactory
{
    public function getSalesFacade(): SalesReclamationGuiToSalesFacadeInterface
    {
        return $this->getProvidedDependency(SalesReclamationGuiDependencyProvider::FACADE_SALES);
    }

    public function getSalesReclamationFacade(): SalesReclamationGuiToSalesReclamationFacadeInterface
    {
        return $this->getProvidedDependency(SalesReclamationGuiDependencyProvider::FACADE_SALES_RECLAMATION);
    }

    public function getSalesReclamationPropelQuery(): SpySalesReclamationQuery
    {
        return $this->getProvidedDependency(SalesReclamationGuiDependencyProvider::PROPEL_QUERY_SALES_RECLAMATION);
    }

    public function createReclamationTable(): ReclamationTable
    {
        return new ReclamationTable(
            $this->getSalesReclamationPropelQuery(),
            $this->getDateTimeService(),
        );
    }

    public function getDateTimeService(): SalesReclamationGuiToUtilDateTimeServiceInterface
    {
        return $this->getProvidedDependency(SalesReclamationGuiDependencyProvider::SERVICE_DATETIME);
    }

    public function getOmsFacade(): SalesReclamationGuiToOmsFacadeInterface
    {
        return $this->getProvidedDependency(SalesReclamationGuiDependencyProvider::FACADE_OMS);
    }

    public function createReclamationItemEventsFinder(): ReclamationItemEventsFinderInterface
    {
        return new ReclamationItemEventsFinder();
    }

    public function getCsrfTokenManager(): CsrfTokenManagerInterface
    {
        return $this->getProvidedDependency(SalesReclamationGuiDependencyProvider::SERVICE_FORM_CSRF_PROVIDER);
    }

    public function getCloseReclamationForm(): FormInterface
    {
        return $this->getFormFactory()->create(CloseReclamationForm::class);
    }
}

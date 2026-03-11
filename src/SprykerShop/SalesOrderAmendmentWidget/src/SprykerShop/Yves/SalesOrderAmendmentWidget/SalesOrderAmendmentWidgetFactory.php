<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerShop\Yves\SalesOrderAmendmentWidget;

use Spryker\Shared\Application\ApplicationConstants;
use Spryker\Yves\Kernel\AbstractFactory;
use SprykerShop\Yves\SalesOrderAmendmentWidget\Dependency\Client\SalesOrderAmendmentWidgetToCartReorderClientInterface;
use SprykerShop\Yves\SalesOrderAmendmentWidget\Dependency\Client\SalesOrderAmendmentWidgetToCustomerClientInterface;
use SprykerShop\Yves\SalesOrderAmendmentWidget\Dependency\Client\SalesOrderAmendmentWidgetToQuoteClientInterface;
use SprykerShop\Yves\SalesOrderAmendmentWidget\Dependency\Client\SalesOrderAmendmentWidgetToSalesOrderAmendmentClientInterface;
use SprykerShop\Yves\SalesOrderAmendmentWidget\Dependency\Client\SalesOrderAmendmentWidgetToZedRequestClientInterface;
use SprykerShop\Yves\SalesOrderAmendmentWidget\Form\CancelOrderAmendmentForm;
use SprykerShop\Yves\SalesOrderAmendmentWidget\Form\Handler\OrderAmendmentHandler;
use SprykerShop\Yves\SalesOrderAmendmentWidget\Form\Handler\OrderAmendmentHandlerInterface;
use SprykerShop\Yves\SalesOrderAmendmentWidget\Form\OrderAmendmentForm;
use Symfony\Component\Form\FormFactory;
use Symfony\Component\Form\FormInterface;

/**
 * @method \SprykerShop\Yves\SalesOrderAmendmentWidget\SalesOrderAmendmentWidgetConfig getConfig()
 */
class SalesOrderAmendmentWidgetFactory extends AbstractFactory
{
    public function getOrderAmendmentForm(): FormInterface
    {
        return $this->getFormFactory()->create(OrderAmendmentForm::class);
    }

    public function getCancelOrderAmendmentForm(): FormInterface
    {
        return $this->getFormFactory()->create(CancelOrderAmendmentForm::class);
    }

    public function createOrderAmendmentHandler(): OrderAmendmentHandlerInterface
    {
        return new OrderAmendmentHandler(
            $this->getCustomerClient(),
            $this->getCartReorderClient(),
            $this->getZedRequestClient(),
            $this->getConfig(),
        );
    }

    public function getFormFactory(): FormFactory
    {
        return $this->getProvidedDependency(ApplicationConstants::FORM_FACTORY);
    }

    public function getCustomerClient(): SalesOrderAmendmentWidgetToCustomerClientInterface
    {
        return $this->getProvidedDependency(SalesOrderAmendmentWidgetDependencyProvider::CLIENT_CUSTOMER);
    }

    public function getCartReorderClient(): SalesOrderAmendmentWidgetToCartReorderClientInterface
    {
        return $this->getProvidedDependency(SalesOrderAmendmentWidgetDependencyProvider::CLIENT_CART_REORDER);
    }

    public function getSalesOrderAmendmentClient(): SalesOrderAmendmentWidgetToSalesOrderAmendmentClientInterface
    {
        return $this->getProvidedDependency(SalesOrderAmendmentWidgetDependencyProvider::CLIENT_SALES_ORDER_AMENDMENT);
    }

    public function getQuoteClient(): SalesOrderAmendmentWidgetToQuoteClientInterface
    {
        return $this->getProvidedDependency(SalesOrderAmendmentWidgetDependencyProvider::CLIENT_QUOTE);
    }

    public function getZedRequestClient(): SalesOrderAmendmentWidgetToZedRequestClientInterface
    {
        return $this->getProvidedDependency(SalesOrderAmendmentWidgetDependencyProvider::CLIENT_ZED_REQUEST);
    }
}

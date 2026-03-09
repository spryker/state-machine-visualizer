<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\SalesOrderAmendmentOms\Business;

use Spryker\Zed\Kernel\Business\AbstractBusinessFactory;
use Spryker\Zed\SalesOrderAmendmentOms\Business\Checker\ConditionChecker;
use Spryker\Zed\SalesOrderAmendmentOms\Business\Checker\ConditionCheckerInterface;
use Spryker\Zed\SalesOrderAmendmentOms\Business\Expander\OrderExpander;
use Spryker\Zed\SalesOrderAmendmentOms\Business\Expander\OrderExpanderInterface;
use Spryker\Zed\SalesOrderAmendmentOms\Business\Mapper\OrderMapper;
use Spryker\Zed\SalesOrderAmendmentOms\Business\Mapper\OrderMapperInterface;
use Spryker\Zed\SalesOrderAmendmentOms\Business\Processor\OrderAmendmentProcessor;
use Spryker\Zed\SalesOrderAmendmentOms\Business\Processor\OrderAmendmentProcessorInterface;
use Spryker\Zed\SalesOrderAmendmentOms\Business\Reader\OmsOrderItemStateReader;
use Spryker\Zed\SalesOrderAmendmentOms\Business\Reader\OmsOrderItemStateReaderInterface;
use Spryker\Zed\SalesOrderAmendmentOms\Business\Reader\OrderReader;
use Spryker\Zed\SalesOrderAmendmentOms\Business\Reader\OrderReaderInterface;
use Spryker\Zed\SalesOrderAmendmentOms\Business\Reader\SalesOrderAmendmentQuoteReader;
use Spryker\Zed\SalesOrderAmendmentOms\Business\Reader\SalesOrderAmendmentQuoteReaderInterface;
use Spryker\Zed\SalesOrderAmendmentOms\Business\Sender\OrderAmendmentStatusMailNotificationSender;
use Spryker\Zed\SalesOrderAmendmentOms\Business\Sender\OrderAmendmentStatusMailNotificationSenderInterface;
use Spryker\Zed\SalesOrderAmendmentOms\Business\Triggerer\OmsEventTriggerer;
use Spryker\Zed\SalesOrderAmendmentOms\Business\Triggerer\OmsEventTriggererInterface;
use Spryker\Zed\SalesOrderAmendmentOms\Business\Updater\ItemReservationUpdater;
use Spryker\Zed\SalesOrderAmendmentOms\Business\Updater\ItemReservationUpdaterInterface;
use Spryker\Zed\SalesOrderAmendmentOms\Business\Validator\CartReorderRequestValidator;
use Spryker\Zed\SalesOrderAmendmentOms\Business\Validator\CartReorderRequestValidatorInterface;
use Spryker\Zed\SalesOrderAmendmentOms\Business\Validator\OrderValidator;
use Spryker\Zed\SalesOrderAmendmentOms\Business\Validator\OrderValidatorInterface;
use Spryker\Zed\SalesOrderAmendmentOms\Business\Validator\QuoteValidator;
use Spryker\Zed\SalesOrderAmendmentOms\Business\Validator\QuoteValidatorInterface;
use Spryker\Zed\SalesOrderAmendmentOms\Business\Validator\SalesOrderAmendmentValidator;
use Spryker\Zed\SalesOrderAmendmentOms\Business\Validator\SalesOrderAmendmentValidatorInterface;
use Spryker\Zed\SalesOrderAmendmentOms\Dependency\Facade\SalesOrderAmendmentOmsToMailFacadeInterface;
use Spryker\Zed\SalesOrderAmendmentOms\Dependency\Facade\SalesOrderAmendmentOmsToOmsFacadeInterface;
use Spryker\Zed\SalesOrderAmendmentOms\Dependency\Facade\SalesOrderAmendmentOmsToSalesFacadeInterface;
use Spryker\Zed\SalesOrderAmendmentOms\Dependency\Facade\SalesOrderAmendmentOmsToSalesOrderAmendmentFacadeInterface;
use Spryker\Zed\SalesOrderAmendmentOms\Dependency\Service\SalesOrderAmendmentOmsToSalesOrderAmendmentServiceInterface;
use Spryker\Zed\SalesOrderAmendmentOms\SalesOrderAmendmentOmsDependencyProvider;

/**
 * @method \Spryker\Zed\SalesOrderAmendmentOms\SalesOrderAmendmentOmsConfig getConfig()
 */
class SalesOrderAmendmentOmsBusinessFactory extends AbstractBusinessFactory
{
    public function createQuoteValidator(): QuoteValidatorInterface
    {
        return new QuoteValidator($this->createOrderValidator());
    }

    public function createOrderValidator(): OrderValidatorInterface
    {
        return new OrderValidator(
            $this->getConfig(),
            $this->getOmsFacade(),
        );
    }

    public function createOrderAmendmentProcessor(): OrderAmendmentProcessorInterface
    {
        return new OrderAmendmentProcessor(
            $this->createOmsEventTriggerer(),
        );
    }

    public function createOmsEventTriggerer(): OmsEventTriggererInterface
    {
        return new OmsEventTriggerer(
            $this->createOrderReader(),
            $this->getConfig(),
            $this->getOmsFacade(),
        );
    }

    public function createSalesOrderAmendmentValidator(): SalesOrderAmendmentValidatorInterface
    {
        return new SalesOrderAmendmentValidator(
            $this->createOrderReader(),
        );
    }

    public function createCartReorderRequestValidator(): CartReorderRequestValidatorInterface
    {
        return new CartReorderRequestValidator($this->createOrderValidator());
    }

    public function createOrderReader(): OrderReaderInterface
    {
        return new OrderReader($this->getSalesFacade());
    }

    public function createOrderExpander(): OrderExpanderInterface
    {
        return new OrderExpander($this->createOrderValidator());
    }

    public function createOmsOrderItemStateReader(): OmsOrderItemStateReaderInterface
    {
        return new OmsOrderItemStateReader(
            $this->getOmsFacade(),
            $this->getConfig(),
        );
    }

    public function createItemReservationUpdater(): ItemReservationUpdaterInterface
    {
        return new ItemReservationUpdater(
            $this->getOmsFacade(),
            $this->createSalesOrderAmendmentQuoteReader(),
            $this->getSalesOrderAmendmentService(),
        );
    }

    public function createConditionChecker(): ConditionCheckerInterface
    {
        return new ConditionChecker($this->createSalesOrderAmendmentQuoteReader());
    }

    public function createOrderAmendmentStatusMailNotificationSender(): OrderAmendmentStatusMailNotificationSenderInterface
    {
        return new OrderAmendmentStatusMailNotificationSender(
            $this->getMailFacade(),
            $this->createSalesOrderAmendmentQuoteReader(),
            $this->getSalesOrderAmendmentFacade(),
            $this->createOrderMapper(),
        );
    }

    public function createOrderMapper(): OrderMapperInterface
    {
        return new OrderMapper();
    }

    public function createSalesOrderAmendmentQuoteReader(): SalesOrderAmendmentQuoteReaderInterface
    {
        return new SalesOrderAmendmentQuoteReader($this->getSalesOrderAmendmentFacade());
    }

    public function getOmsFacade(): SalesOrderAmendmentOmsToOmsFacadeInterface
    {
        return $this->getProvidedDependency(SalesOrderAmendmentOmsDependencyProvider::FACADE_OMS);
    }

    public function getSalesFacade(): SalesOrderAmendmentOmsToSalesFacadeInterface
    {
        return $this->getProvidedDependency(SalesOrderAmendmentOmsDependencyProvider::FACADE_SALES);
    }

    public function getSalesOrderAmendmentFacade(): SalesOrderAmendmentOmsToSalesOrderAmendmentFacadeInterface
    {
        return $this->getProvidedDependency(SalesOrderAmendmentOmsDependencyProvider::FACADE_SALES_ORDER_AMENDMENT);
    }

    public function getMailFacade(): SalesOrderAmendmentOmsToMailFacadeInterface
    {
        return $this->getProvidedDependency(SalesOrderAmendmentOmsDependencyProvider::FACADE_MAIL);
    }

    public function getSalesOrderAmendmentService(): SalesOrderAmendmentOmsToSalesOrderAmendmentServiceInterface
    {
        return $this->getProvidedDependency(SalesOrderAmendmentOmsDependencyProvider::SERVICE_SALES_ORDER_AMENDMENT);
    }
}

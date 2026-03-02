<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerShop\Yves\QuoteRequestAgentPage;

use Generated\Shared\Transfer\QuoteRequestTransfer;
use Spryker\Shared\Application\ApplicationConstants;
use Spryker\Yves\Kernel\AbstractFactory;
use Spryker\Yves\StepEngine\Dependency\Step\StepInterface;
use SprykerShop\Yves\QuoteRequestAgentPage\Checker\QuoteChecker;
use SprykerShop\Yves\QuoteRequestAgentPage\Checker\QuoteCheckerInterface;
use SprykerShop\Yves\QuoteRequestAgentPage\CheckoutStep\EntryStep;
use SprykerShop\Yves\QuoteRequestAgentPage\CheckoutStep\SaveRequestForQuoteStep;
use SprykerShop\Yves\QuoteRequestAgentPage\Converter\QuoteRequestConverter;
use SprykerShop\Yves\QuoteRequestAgentPage\Converter\QuoteRequestConverterInterface;
use SprykerShop\Yves\QuoteRequestAgentPage\Dependency\Client\QuoteRequestAgentPageToCartClientInterface;
use SprykerShop\Yves\QuoteRequestAgentPage\Dependency\Client\QuoteRequestAgentPageToCompanyUserClientInterface;
use SprykerShop\Yves\QuoteRequestAgentPage\Dependency\Client\QuoteRequestAgentPageToCustomerClientInterface;
use SprykerShop\Yves\QuoteRequestAgentPage\Dependency\Client\QuoteRequestAgentPageToLocaleClientInterface;
use SprykerShop\Yves\QuoteRequestAgentPage\Dependency\Client\QuoteRequestAgentPageToMessengerClientInterface;
use SprykerShop\Yves\QuoteRequestAgentPage\Dependency\Client\QuoteRequestAgentPageToPersistentCartClientInterface;
use SprykerShop\Yves\QuoteRequestAgentPage\Dependency\Client\QuoteRequestAgentPageToPriceClientInterface;
use SprykerShop\Yves\QuoteRequestAgentPage\Dependency\Client\QuoteRequestAgentPageToQuoteClientInterface;
use SprykerShop\Yves\QuoteRequestAgentPage\Dependency\Client\QuoteRequestAgentPageToQuoteRequestAgentClientInterface;
use SprykerShop\Yves\QuoteRequestAgentPage\Dependency\Client\QuoteRequestAgentPageToQuoteRequestClientInterface;
use SprykerShop\Yves\QuoteRequestAgentPage\Dependency\Client\QuoteRequestAgentPageToStoreClientInterface;
use SprykerShop\Yves\QuoteRequestAgentPage\Dependency\Service\QuoteRequestAgentPageToShipmentServiceInterface;
use SprykerShop\Yves\QuoteRequestAgentPage\Dependency\Service\QuoteRequestAgentPageToUtilDateTimeServiceInterface;
use SprykerShop\Yves\QuoteRequestAgentPage\Extractor\ExpenseExtractor;
use SprykerShop\Yves\QuoteRequestAgentPage\Extractor\ExpenseExtractorInterface;
use SprykerShop\Yves\QuoteRequestAgentPage\Extractor\ItemExtractor;
use SprykerShop\Yves\QuoteRequestAgentPage\Extractor\ItemExtractorInterface;
use SprykerShop\Yves\QuoteRequestAgentPage\Form\DataProvider\QuoteRequestAgentFormDataProvider;
use SprykerShop\Yves\QuoteRequestAgentPage\Form\Handler\QuoteRequestAgentCreateHandler;
use SprykerShop\Yves\QuoteRequestAgentPage\Form\Handler\QuoteRequestAgentCreateHandlerInterface;
use SprykerShop\Yves\QuoteRequestAgentPage\Form\Listener\QuoteRequestAgentFormEventsListener;
use SprykerShop\Yves\QuoteRequestAgentPage\Form\Listener\QuoteRequestAgentFormEventsListenerInterface;
use SprykerShop\Yves\QuoteRequestAgentPage\Form\QuoteRequestAgentCreateForm;
use SprykerShop\Yves\QuoteRequestAgentPage\Form\QuoteRequestAgentEditAddressConfirmForm;
use SprykerShop\Yves\QuoteRequestAgentPage\Form\QuoteRequestAgentEditItemsConfirmForm;
use SprykerShop\Yves\QuoteRequestAgentPage\Form\QuoteRequestAgentEditShipmentConfirmForm;
use SprykerShop\Yves\QuoteRequestAgentPage\Form\QuoteRequestAgentForm;
use SprykerShop\Yves\QuoteRequestAgentPage\Grouper\ShipmentGrouper;
use SprykerShop\Yves\QuoteRequestAgentPage\Grouper\ShipmentGrouperInterface;
use SprykerShop\Yves\QuoteRequestAgentPage\Impersonator\CompanyUserImpersonator;
use SprykerShop\Yves\QuoteRequestAgentPage\Impersonator\CompanyUserImpersonatorInterface;
use SprykerShop\Yves\QuoteRequestAgentPage\Plugin\Router\QuoteRequestAgentPageRouteProviderPlugin;
use SprykerShop\Yves\QuoteRequestAgentPage\Resolver\CheckoutStepResolver;
use SprykerShop\Yves\QuoteRequestAgentPage\Resolver\CheckoutStepResolverInterface;
use Symfony\Component\Form\FormFactory;
use Symfony\Component\Form\FormInterface;

/**
 * @method \SprykerShop\Yves\QuoteRequestAgentPage\QuoteRequestAgentPageConfig getConfig()
 */
class QuoteRequestAgentPageFactory extends AbstractFactory
{
    /**
     * @uses \SprykerShop\Yves\CheckoutPage\Plugin\Router\CheckoutPageRouteProviderPlugin::ROUTE_NAME_CHECKOUT_INDEX
     *
     * @var string
     */
    protected const ROUTE_CHECKOUT_INDEX = 'checkout-index';

    /**
     * @uses \SprykerShop\Yves\QuoteRequestAgentPage\Plugin\Router\QuoteRequestAgentPageRouteProviderPlugin::ROUTE_NAME_QUOTE_REQUEST_AGENT
     *
     * @var string
     */
    protected const ROUTE_QUOTE_REQUEST_AGENT = 'agent/quote-request';

    /**
     * @uses \SprykerShop\Yves\QuoteRequestAgentPage\Plugin\Router\QuoteRequestAgentPageRouteProviderPlugin::ROUTE_NAME_QUOTE_REQUEST_AGENT_CHECKOUT_SAVE
     *
     * @var string
     */
    protected const ROUTE_QUOTE_REQUEST_AGENT_CHECKOUT_SAVE = 'agent/quote-request/checkout-save';

    public function getQuoteRequestAgentForm(QuoteRequestTransfer $quoteRequestTransfer): FormInterface
    {
        $quoteRequestAgentFormDataProvider = $this->createQuoteRequestAgentFormDataProvider();

        return $this->getFormFactory()->create(
            QuoteRequestAgentForm::class,
            $quoteRequestTransfer,
            $quoteRequestAgentFormDataProvider->getOptions($quoteRequestTransfer),
        );
    }

    public function getQuoteRequestAgentEditItemsConfirmForm(QuoteRequestTransfer $quoteRequestTransfer): FormInterface
    {
        return $this->getFormFactory()->create(
            QuoteRequestAgentEditItemsConfirmForm::class,
            $quoteRequestTransfer,
        );
    }

    public function getQuoteRequestAgentEditAddressConfirmForm(QuoteRequestTransfer $quoteRequestTransfer): FormInterface
    {
        return $this->getFormFactory()->create(
            QuoteRequestAgentEditAddressConfirmForm::class,
            $quoteRequestTransfer,
        );
    }

    public function getQuoteRequestAgentEditShipmentConfirmForm(QuoteRequestTransfer $quoteRequestTransfer): FormInterface
    {
        return $this->getFormFactory()->create(
            QuoteRequestAgentEditShipmentConfirmForm::class,
            $quoteRequestTransfer,
        );
    }

    public function createQuoteRequestAgentFormDataProvider(): QuoteRequestAgentFormDataProvider
    {
        return new QuoteRequestAgentFormDataProvider(
            $this->getCartClient(),
            $this->getPriceClient(),
            $this->getLocaleClient(),
            $this->createShipmentGrouper(),
        );
    }

    public function getQuoteRequestAgentCreateForm(): FormInterface
    {
        return $this->getFormFactory()->create(QuoteRequestAgentCreateForm::class);
    }

    public function createQuoteRequestAgentCreateHandler(): QuoteRequestAgentCreateHandlerInterface
    {
        return new QuoteRequestAgentCreateHandler(
            $this->getQuoteRequestAgentClient(),
        );
    }

    public function createShipmentGrouper(): ShipmentGrouperInterface
    {
        return new ShipmentGrouper(
            $this->getShipmentService(),
            $this->createItemExtractor(),
            $this->createQuoteChecker(),
        );
    }

    public function createItemExtractor(): ItemExtractorInterface
    {
        return new ItemExtractor($this->createQuoteChecker());
    }

    public function createQuoteChecker(): QuoteCheckerInterface
    {
        return new QuoteChecker();
    }

    public function createCompanyUserImpersonator(): CompanyUserImpersonatorInterface
    {
        return new CompanyUserImpersonator();
    }

    public function createQuoteRequestConverter(): QuoteRequestConverterInterface
    {
        return new QuoteRequestConverter(
            $this->getMessengerClient(),
            $this->getQuoteRequestAgentClient(),
        );
    }

    public function createQuoteRequestAgentFormEventsListener(): QuoteRequestAgentFormEventsListenerInterface
    {
        return new QuoteRequestAgentFormEventsListener();
    }

    public function createEntryStep(): StepInterface
    {
        return new EntryStep(
            static::ROUTE_CHECKOUT_INDEX,
            QuoteRequestAgentPageRouteProviderPlugin::ROUTE_NAME_QUOTE_REQUEST_AGENT,
        );
    }

    public function createSaveRequestForQuoteStep(): StepInterface
    {
        return new SaveRequestForQuoteStep(
            static::ROUTE_QUOTE_REQUEST_AGENT_CHECKOUT_SAVE,
            QuoteRequestAgentPageRouteProviderPlugin::ROUTE_NAME_QUOTE_REQUEST_AGENT,
        );
    }

    public function createCheckoutStepResolver(): CheckoutStepResolverInterface
    {
        return new CheckoutStepResolver(
            $this->createEntryStep(),
            $this->createSaveRequestForQuoteStep(),
        );
    }

    public function createExpenseExtractor(): ExpenseExtractorInterface
    {
        return new ExpenseExtractor($this->getShipmentService());
    }

    public function getFormFactory(): FormFactory
    {
        return $this->getProvidedDependency(ApplicationConstants::FORM_FACTORY);
    }

    /**
     * @return array<\SprykerShop\Yves\QuoteRequestAgentPageExtension\Dependency\Plugin\QuoteRequestAgentFormMetadataFieldPluginInterface>
     */
    public function getQuoteRequestAgentFormMetadataFieldPlugins(): array
    {
        return $this->getProvidedDependency(QuoteRequestAgentPageDependencyProvider::PLUGINS_QUOTE_REQUEST_AGENT_FORM_METADATA_FIELD);
    }

    public function getQuoteRequestClient(): QuoteRequestAgentPageToQuoteRequestClientInterface
    {
        return $this->getProvidedDependency(QuoteRequestAgentPageDependencyProvider::CLIENT_QUOTE_REQUEST);
    }

    public function getShipmentService(): QuoteRequestAgentPageToShipmentServiceInterface
    {
        return $this->getProvidedDependency(QuoteRequestAgentPageDependencyProvider::SERVICE_SHIPMENT);
    }

    public function getCompanyUserClient(): QuoteRequestAgentPageToCompanyUserClientInterface
    {
        return $this->getProvidedDependency(QuoteRequestAgentPageDependencyProvider::CLIENT_COMPANY_USER);
    }

    public function getQuoteClient(): QuoteRequestAgentPageToQuoteClientInterface
    {
        return $this->getProvidedDependency(QuoteRequestAgentPageDependencyProvider::CLIENT_QUOTE);
    }

    public function getCartClient(): QuoteRequestAgentPageToCartClientInterface
    {
        return $this->getProvidedDependency(QuoteRequestAgentPageDependencyProvider::CLIENT_CART);
    }

    public function getPriceClient(): QuoteRequestAgentPageToPriceClientInterface
    {
        return $this->getProvidedDependency(QuoteRequestAgentPageDependencyProvider::CLIENT_PRICE);
    }

    public function getLocaleClient(): QuoteRequestAgentPageToLocaleClientInterface
    {
        return $this->getProvidedDependency(QuoteRequestAgentPageDependencyProvider::CLIENT_LOCALE);
    }

    public function getUtilDateTimeService(): QuoteRequestAgentPageToUtilDateTimeServiceInterface
    {
        return $this->getProvidedDependency(QuoteRequestAgentPageDependencyProvider::SERVICE_UTIL_DATE_TIME);
    }

    public function getQuoteRequestAgentClient(): QuoteRequestAgentPageToQuoteRequestAgentClientInterface
    {
        return $this->getProvidedDependency(QuoteRequestAgentPageDependencyProvider::CLIENT_QUOTE_REQUEST_AGENT);
    }

    public function getCustomerClient(): QuoteRequestAgentPageToCustomerClientInterface
    {
        return $this->getProvidedDependency(QuoteRequestAgentPageDependencyProvider::CLIENT_CUSTOMER);
    }

    public function getStoreClient(): QuoteRequestAgentPageToStoreClientInterface
    {
        return $this->getProvidedDependency(QuoteRequestAgentPageDependencyProvider::CLIENT_STORE);
    }

    public function getMessengerClient(): QuoteRequestAgentPageToMessengerClientInterface
    {
        return $this->getProvidedDependency(QuoteRequestAgentPageDependencyProvider::CLIENT_MESSENGER);
    }

    public function getPersistentCartClient(): QuoteRequestAgentPageToPersistentCartClientInterface
    {
        return $this->getProvidedDependency(QuoteRequestAgentPageDependencyProvider::CLIENT_PERSISTENT_CART);
    }
}

<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerShop\Yves\MultiCartWidget;

use Spryker\Yves\Kernel\AbstractFactory;
use SprykerShop\Yves\MultiCartWidget\DataProvider\MiniCartWidgetDataProvider;
use SprykerShop\Yves\MultiCartWidget\DataProvider\MiniCartWidgetDataProviderInterface;
use SprykerShop\Yves\MultiCartWidget\Dependency\Client\MultiCartWidgetToMultiCartClientInterface;
use SprykerShop\Yves\MultiCartWidget\Dependency\Client\MultiCartWidgetToQuoteClientInterface;
use SprykerShop\Yves\MultiCartWidget\Expander\MiniCartViewExpander;
use SprykerShop\Yves\MultiCartWidget\Expander\MiniCartViewExpanderInterface;
use SprykerShop\Yves\MultiCartWidget\Form\MultiCartClearForm;
use SprykerShop\Yves\MultiCartWidget\Form\MultiCartDuplicateForm;
use SprykerShop\Yves\MultiCartWidget\Form\MultiCartSetDefaultForm;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Form\FormInterface;
use Twig\Environment;

class MultiCartWidgetFactory extends AbstractFactory
{
    public function createMiniCartWidgetDataProvider(): MiniCartWidgetDataProviderInterface
    {
        return new MiniCartWidgetDataProvider($this->getMultiCartClient());
    }

    public function createMiniCartViewExpander(): MiniCartViewExpanderInterface
    {
        return new MiniCartViewExpander($this->createMiniCartWidgetDataProvider(), $this->getTwigEnvironment());
    }

    public function getMultiCartClient(): MultiCartWidgetToMultiCartClientInterface
    {
        return $this->getProvidedDependency(MultiCartWidgetDependencyProvider::CLIENT_MULTI_CART);
    }

    public function getQuoteClient(): MultiCartWidgetToQuoteClientInterface
    {
        return $this->getProvidedDependency(MultiCartWidgetDependencyProvider::CLIENT_QUOTE);
    }

    public function getViewExtendWidgetPlugins(): array
    {
        return $this->getProvidedDependency(MultiCartWidgetDependencyProvider::PLUGINS_VIEW_EXTEND);
    }

    public function getFormFactory(): FormFactoryInterface
    {
        return $this->getProvidedDependency(MultiCartWidgetDependencyProvider::FORM_FACTORY);
    }

    public function getMultiCartClearForm(): FormInterface
    {
        return $this->getFormFactory()->create(MultiCartClearForm::class);
    }

    public function getMultiCartDuplicateForm(): FormInterface
    {
        return $this->getFormFactory()->create(MultiCartDuplicateForm::class);
    }

    public function getMultiCartSetDefaultForm(): FormInterface
    {
        return $this->getFormFactory()->create(MultiCartSetDefaultForm::class);
    }

    public function getTwigEnvironment(): Environment
    {
        return $this->getProvidedDependency(MultiCartWidgetDependencyProvider::TWIG_ENVIRONMENT);
    }
}

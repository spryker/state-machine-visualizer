<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerShop\Yves\MultiCartWidget\Widget;

use Generated\Shared\Transfer\QuoteTransfer;
use Spryker\Yves\Kernel\Widget\AbstractWidget;
use Symfony\Component\Form\FormView;

/**
 * @method \SprykerShop\Yves\MultiCartWidget\MultiCartWidgetFactory getFactory()
 */
class CartOperationsWidget extends AbstractWidget
{
    public function __construct(QuoteTransfer $quoteTransfer)
    {
        $this->addParameter('cart', $quoteTransfer)
            ->addParameter('isMultiCartAllowed', $this->isMultiCartAllowed())
            ->addParameter('isDeleteCartAllowed', $this->isDeleteCartAllowed())
            ->addParameter('multiCartClearForm', $this->getMultiCartClearFormView())
            ->addParameter('multiCartDuplicateForm', $this->getMultiCartDuplicateFormView())
            ->addParameter('multiCartSetDefaultForm', $this->getMultiCartSetDefaultFormView());

        /** @deprecated Use global widgets instead. */
        $this->addWidgets($this->getFactory()->getViewExtendWidgetPlugins());
    }

    public static function getName(): string
    {
        return 'CartOperationsWidget';
    }

    public static function getTemplate(): string
    {
        return '@MultiCartWidget/views/cart-operations/cart-operations.twig';
    }

    protected function isMultiCartAllowed(): bool
    {
        return $this->getFactory()
            ->getMultiCartClient()
            ->isMultiCartAllowed();
    }

    protected function isDeleteCartAllowed(): bool
    {
        $numberOfQuotes = count($this->getFactory()
            ->getMultiCartClient()
            ->getQuoteCollection()
            ->getQuotes());

        return $numberOfQuotes > 1;
    }

    protected function getMultiCartClearFormView(): FormView
    {
        return $this->getFactory()->getMultiCartClearForm()->createView();
    }

    protected function getMultiCartDuplicateFormView(): FormView
    {
        return $this->getFactory()->getMultiCartDuplicateForm()->createView();
    }

    protected function getMultiCartSetDefaultFormView(): FormView
    {
        return $this->getFactory()->getMultiCartSetDefaultForm()->createView();
    }
}

<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerShop\Yves\SalesOrderAmendmentWidget\Widget;

use Generated\Shared\Transfer\QuoteTransfer;
use Spryker\Yves\Kernel\Widget\AbstractWidget;

/**
 * @method \SprykerShop\Yves\SalesOrderAmendmentWidget\SalesOrderAmendmentWidgetFactory getFactory()
 */
class CancelOrderAmendmentWidget extends AbstractWidget
{
    /**
     * @var string
     */
    protected const PARAMETER_FORM = 'form';

    /**
     * @var string
     */
    protected const PARAMETER_QUOTE = 'quote';

    /**
     * @var string
     */
    protected const PARAMETER_IS_VISIBLE = 'isVisible';

    public function __construct(QuoteTransfer $quoteTransfer)
    {
        $this->addFormParameter();
        $this->addQuoteParameter($quoteTransfer);
        $this->addIsVisibleParameter($quoteTransfer);
    }

    public static function getName(): string
    {
        return 'CancelOrderAmendmentWidget';
    }

    public static function getTemplate(): string
    {
        return '@SalesOrderAmendmentWidget/views/cancel-order-amendment/cancel-order-amendment.twig';
    }

    protected function addFormParameter(): void
    {
        $this->addParameter(static::PARAMETER_FORM, $this->getFactory()->getCancelOrderAmendmentForm()->createView());
    }

    protected function addQuoteParameter(QuoteTransfer $quoteTransfer): void
    {
        $this->addParameter(static::PARAMETER_QUOTE, $quoteTransfer);
    }

    protected function addIsVisibleParameter(QuoteTransfer $quoteTransfer): void
    {
        $this->addParameter(static::PARAMETER_IS_VISIBLE, (bool)$quoteTransfer->getAmendmentOrderReference());
    }
}

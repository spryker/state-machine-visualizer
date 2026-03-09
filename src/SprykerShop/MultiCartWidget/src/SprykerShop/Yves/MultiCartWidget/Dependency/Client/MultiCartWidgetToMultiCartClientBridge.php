<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerShop\Yves\MultiCartWidget\Dependency\Client;

use Generated\Shared\Transfer\QuoteCollectionTransfer;
use Generated\Shared\Transfer\QuoteTransfer;

class MultiCartWidgetToMultiCartClientBridge implements MultiCartWidgetToMultiCartClientInterface
{
    /**
     * @var \Spryker\Client\MultiCart\MultiCartClientInterface
     */
    protected $multiCartClient;

    /**
     * @param \Spryker\Client\MultiCart\MultiCartClientInterface $multiCartClient
     */
    public function __construct($multiCartClient)
    {
        $this->multiCartClient = $multiCartClient;
    }

    public function getQuoteCollection(): QuoteCollectionTransfer
    {
        return $this->multiCartClient->getQuoteCollection();
    }

    public function isMultiCartAllowed(): bool
    {
        return $this->multiCartClient->isMultiCartAllowed();
    }

    public function getDefaultCart(): QuoteTransfer
    {
        return $this->multiCartClient->getDefaultCart();
    }
}

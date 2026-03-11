<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerShop\Yves\MultiCartWidget\Dependency\Client;

use Generated\Shared\Transfer\QuoteCollectionTransfer;
use Generated\Shared\Transfer\QuoteTransfer;

interface MultiCartWidgetToMultiCartClientInterface
{
    public function getQuoteCollection(): QuoteCollectionTransfer;

    public function isMultiCartAllowed(): bool;

    public function getDefaultCart(): QuoteTransfer;
}

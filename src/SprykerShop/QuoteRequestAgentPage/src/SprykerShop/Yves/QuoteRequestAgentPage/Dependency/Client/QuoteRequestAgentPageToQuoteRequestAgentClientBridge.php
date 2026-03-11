<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerShop\Yves\QuoteRequestAgentPage\Dependency\Client;

use Generated\Shared\Transfer\QuoteRequestFilterTransfer;
use Generated\Shared\Transfer\QuoteRequestResponseTransfer;
use Generated\Shared\Transfer\QuoteRequestTransfer;
use Generated\Shared\Transfer\QuoteResponseTransfer;
use Generated\Shared\Transfer\QuoteTransfer;

class QuoteRequestAgentPageToQuoteRequestAgentClientBridge implements QuoteRequestAgentPageToQuoteRequestAgentClientInterface
{
    /**
     * @var \Spryker\Client\QuoteRequestAgent\QuoteRequestAgentClientInterface
     */
    protected $quoteRequestAgentClient;

    /**
     * @param \Spryker\Client\QuoteRequestAgent\QuoteRequestAgentClientInterface $quoteRequestAgentClient
     */
    public function __construct($quoteRequestAgentClient)
    {
        $this->quoteRequestAgentClient = $quoteRequestAgentClient;
    }

    public function createQuoteRequest(QuoteRequestTransfer $quoteRequestTransfer): QuoteRequestResponseTransfer
    {
        return $this->quoteRequestAgentClient->createQuoteRequest($quoteRequestTransfer);
    }

    public function updateQuoteRequest(QuoteRequestTransfer $quoteRequestTransfer): QuoteRequestResponseTransfer
    {
        return $this->quoteRequestAgentClient->updateQuoteRequest($quoteRequestTransfer);
    }

    public function cancelQuoteRequest(QuoteRequestFilterTransfer $quoteRequestFilterTransfer): QuoteRequestResponseTransfer
    {
        return $this->quoteRequestAgentClient->cancelQuoteRequest($quoteRequestFilterTransfer);
    }

    public function reviseQuoteRequest(QuoteRequestFilterTransfer $quoteRequestFilterTransfer): QuoteRequestResponseTransfer
    {
        return $this->quoteRequestAgentClient->reviseQuoteRequest($quoteRequestFilterTransfer);
    }

    public function convertQuoteRequestToQuote(QuoteRequestTransfer $quoteRequestTransfer): QuoteResponseTransfer
    {
        return $this->quoteRequestAgentClient->convertQuoteRequestToQuote($quoteRequestTransfer);
    }

    public function sendQuoteRequestToCustomer(QuoteRequestFilterTransfer $quoteRequestFilterTransfer): QuoteRequestResponseTransfer
    {
        return $this->quoteRequestAgentClient->sendQuoteRequestToCustomer($quoteRequestFilterTransfer);
    }

    public function findQuoteRequest(QuoteRequestFilterTransfer $quoteRequestFilterTransfer): ?QuoteRequestTransfer
    {
        return $this->quoteRequestAgentClient->findQuoteRequest($quoteRequestFilterTransfer);
    }

    public function isQuoteRequestCancelable(QuoteRequestTransfer $quoteRequestTransfer): bool
    {
        return $this->quoteRequestAgentClient->isQuoteRequestCancelable($quoteRequestTransfer);
    }

    public function isQuoteRequestRevisable(QuoteRequestTransfer $quoteRequestTransfer): bool
    {
        return $this->quoteRequestAgentClient->isQuoteRequestRevisable($quoteRequestTransfer);
    }

    public function isQuoteRequestEditable(QuoteRequestTransfer $quoteRequestTransfer): bool
    {
        return $this->quoteRequestAgentClient->isQuoteRequestEditable($quoteRequestTransfer);
    }

    public function isEditableQuoteRequestVersion(QuoteTransfer $quoteTransfer): bool
    {
        return $this->quoteRequestAgentClient->isEditableQuoteRequestVersion($quoteTransfer);
    }
}

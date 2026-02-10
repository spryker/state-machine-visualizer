---
paths: "**/Client/**/*Plugin.php"
---

**Client Plugin Implementation Example**
```php

namespace [Spryker,Pyz...,OrganisationNamespace]\Client\ExampleModule\Plugin\Quote;

use Generated\Shared\Transfer\QuoteTransfer;
use Spryker\Client\Kernel\AbstractPlugin;
use [Spryker,Pyz...,OrganisationNamespace]\Client\QuoteExtension\Dependency\Plugin\QuoteTransferExpanderPluginInterface;

/**
 * @method \[Spryker,Pyz...,OrganisationNamespace]\Client\ExampleModule\ExampleModuleClient getClient()
 * @method \[Spryker,Pyz...,OrganisationNamespace]\Client\ExampleModule\ExampleModuleFactory getFactory()
 */
class ExampleQuoteExpanderPlugin extends AbstractPlugin implements QuoteTransferExpanderPluginInterface
{
    /**
     * {@inheritDoc}
     * - Expands quote transfer with example data.
     * - Returns expanded quote transfer.
     *
     * @api
     *
     * @param \Generated\Shared\Transfer\QuoteTransfer $quoteTransfer
     *
     * @return \Generated\Shared\Transfer\QuoteTransfer
     */
    public function expandQuote(QuoteTransfer $quoteTransfer): QuoteTransfer
    {
        if (!$this->getFactory()->getConfig()->isExampleFeatureEnabled()) {
            return $quoteTransfer;
        }

        return $this->getClient()->expandQuote($quoteTransfer);
    }
}
```

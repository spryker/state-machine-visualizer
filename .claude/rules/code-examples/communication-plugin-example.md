---
paths: "**/Zed/**/Communication/**/*Plugin.php"
---

**Plugin Implementation Example (With Config Check)**
```php

namespace [Spryker,Pyz...,OrganisationNamespace]\Zed\ExampleModule\Communication\Plugin\Sales;

use Generated\Shared\Transfer\QuoteTransfer;
use Generated\Shared\Transfer\SpySalesOrderEntityTransfer;
use Spryker\Zed\Kernel\Communication\AbstractPlugin;
use [Spryker,Pyz...,OrganisationNamespace]\Zed\SalesExtension\Dependency\Plugin\OrderExpanderPreSavePluginInterface;

/**
 * @method \[Spryker,Pyz...,OrganisationNamespace]\Zed\ExampleModule\ExampleModuleConfig getConfig()
 * @method \[Spryker,Pyz...,OrganisationNamespace]\Zed\ExampleModule\Business\ExampleModuleFacadeInterface getFacade()
 * @method \[Spryker,Pyz...,OrganisationNamespace]\Zed\ExampleModule\Communication\ExampleModuleCommunicationFactory getFactory()
 * @method \[Spryker,Pyz...,OrganisationNamespace]\Zed\ExampleModule\Business\ExampleModuleBusinessFactory getBusinessFactory() // to get models from Business layer if needed
 */
class ExampleOrderExpanderPlugin extends AbstractPlugin implements OrderExpanderPreSavePluginInterface
{
    /**
     * {@inheritDoc}
     * - Adds example data to the sales order before save if feature is enabled.
     * - Returns expanded sales order entity transfer.
     *
     * @api
     *
     * @param \Generated\Shared\Transfer\SpySalesOrderEntityTransfer $salesOrderEntityTransfer
     * @param \Generated\Shared\Transfer\QuoteTransfer $quoteTransfer
     *
     * @return \Generated\Shared\Transfer\SpySalesOrderEntityTransfer
     */
    public function expand(
        SpySalesOrderEntityTransfer $salesOrderEntityTransfer,
        QuoteTransfer $quoteTransfer,
    ): SpySalesOrderEntityTransfer {
        if (!$this->getConfig()->isExampleFeatureEnabled()) {
            return $salesOrderEntityTransfer;
        }

        $this->getBusinessFactory()->createExampleModel()
            ->performExampleBusinessLogic($salesOrderEntityTransfer, $quoteTransfer);

        return $this->getFacade()->expandSalesOrder($salesOrderEntityTransfer, $quoteTransfer);
    }
}
```

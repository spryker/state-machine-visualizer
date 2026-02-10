---
paths: "**/Service/**/Plugin/**/*Plugin.php"
---

**Service Plugin Implementation Example**
```php

namespace [Spryker,Pyz...,OrganisationNamespace]\Service\ExampleModule\Plugin\PriceProduct;

use Generated\Shared\Transfer\PriceProductFilterTransfer;
use Spryker\Service\Kernel\AbstractPlugin;
use [Spryker,Pyz...,OrganisationNamespace]\Service\PriceProductExtension\Dependency\Plugin\PriceProductFilterPluginInterface;
use [Spryker,Pyz...,OrganisationNamespace]\Shared\ExampleModule\ExampleModuleConfig;

/**
 * @method \[Spryker,Pyz...,OrganisationNamespace]\Service\ExampleModule\ExampleModuleServiceInterface getService()
 * @method \[Spryker,Pyz...,OrganisationNamespace]\Service\ExampleModule\ExampleModuleConfig getConfig()
 * @method \[Spryker,Pyz...,OrganisationNamespace]\Service\ExampleModule\ExampleModuleServiceFactory getFactory()
 */
class ExamplePriceProductFilterPlugin extends AbstractPlugin implements PriceProductFilterPluginInterface
{
    /**
     * {@inheritDoc}
     * - Filters price products by example criteria.
     * - Returns filtered price product transfers.
     *
     * @api
     *
     * @param array<\Generated\Shared\Transfer\PriceProductTransfer> $priceProductTransfers
     * @param \Generated\Shared\Transfer\PriceProductFilterTransfer $priceProductFilterTransfer
     *
     * @return array<\Generated\Shared\Transfer\PriceProductTransfer>
     */
    public function filter(array $priceProductTransfers, PriceProductFilterTransfer $priceProductFilterTransfer): array
    {
        return $this->getService()->filterPriceProducts(
            $priceProductTransfers,
            $priceProductFilterTransfer,
        );
    }

    /**
     * {@inheritDoc}
     *
     * @api
     *
     * @return string
     */
    public function getDimensionName(): string
    {
        return $this->getConfig()->getExampleDimensionName();
    }
}
```

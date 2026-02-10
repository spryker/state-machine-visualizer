---
paths: "**/Service/**/*{Service,ServiceInterface}.php"
---
**Service Implementation Example**
```php

namespace [Spryker,Pyz...,OrganisationNamespace]\Service\ExampleModule;

use Spryker\Service\Kernel\AbstractService;

// use Spryker\Service\ExampleModule\ExampleModuleService as SprykerExampleModuleService; if extending from Spryker implementation on project level

/**
 * @method \[Spryker,Pyz...,OrganisationNamespace]\Service\ExampleModule\ExampleModuleServiceFactory getFactory()
 */
class ExampleModuleService extends AbstractService implements ExampleModuleServiceInterface
{
    /**
     * {@inheritDoc}
     *
     * @api
     *
     * @param string $data
     * @param string $format
     *
     * @return string
     */
    public function formatData(string $data, string $format): string
    {
        return $this->getFactory()
            ->createDataFormatter()
            ->format($data, $format);
    }
}
```

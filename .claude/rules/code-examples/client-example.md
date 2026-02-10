---
paths: "**/Client/**/*{Client,ClientInterface}.php"
---

**Client Implementation Example**
```php

namespace [Spryker,Pyz...,OrganisationNamespace]\Client\ExampleModule;

use Generated\Shared\Transfer\ExampleCollectionTransfer;
use Generated\Shared\Transfer\ExampleCriteriaTransfer;
use Generated\Shared\Transfer\ExampleTransfer;
use Spryker\Client\Kernel\AbstractClient;

// use Spryker\Client\ExampleModule\ExampleModuleClient as SprykerExampleModuleClient; if extending from Spryker implementation on project level

/**
 * @method \[Spryker,Pyz...,OrganisationNamespace]\Client\ExampleModule\ExampleModuleFactory getFactory()
 */
class ExampleModuleClient extends AbstractClient implements ExampleModuleClientInterface
{
    /**
     * {@inheritDoc}
     *
     * @api
     *
     * @param \Generated\Shared\Transfer\ExampleCriteriaTransfer $exampleCriteriaTransfer
     *
     * @return \Generated\Shared\Transfer\ExampleTransfer|null
     */
    public function findExample(ExampleCriteriaTransfer $exampleCriteriaTransfer): ?ExampleTransfer
    {
        return $this->getFactory()
            ->createExampleStorageReader()
            ->findExample($exampleCriteriaTransfer);
    }
}
```

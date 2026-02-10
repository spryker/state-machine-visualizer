---
paths: "**/Zed/**/*{Facade,FacadeInterface}.php"
---

**Facade Implementation Example**
```php

namespace [Spryker,Pyz...,OrganisationNamespace]\Zed\ExampleModule\Business;

use Generated\Shared\Transfer\ExampleCollectionTransfer;
use Generated\Shared\Transfer\ExampleCriteriaTransfer;
use Generated\Shared\Transfer\ExampleTransfer;
use Spryker\Zed\Kernel\Business\AbstractFacade;

// use Spryker\Zed\ExampleModule\Business\ExampleModuleFacade as SprykerExampleModuleFacade; if extending from Spryker implementation on project level

/**
 * @method \[Spryker,Pyz...,OrganisationNamespace]\Zed\ExampleModule\Business\ExampleModuleBusinessFactory getFactory()
 * @method \[Spryker,Pyz...,OrganisationNamespace]\Zed\ExampleModule\Persistence\ExampleModuleRepositoryInterface getRepository()
 * @method \[Spryker,Pyz...,OrganisationNamespace]\Zed\ExampleModule\Persistence\ExampleModuleEntityManagerInterface getEntityManager()
 */
class ExampleModuleFacade extends AbstractFacade implements ExampleModuleFacadeInterface
{
    /**
     * {@inheritDoc}
     *
     * @api
     *
     * @param \Generated\Shared\Transfer\ExampleCollectionTransfer $exampleCollectionTransfer
     *
     * @return \Generated\Shared\Transfer\ExampleCollectionTransfer
     */
    public function expandExampleCollection(ExampleCollectionTransfer $exampleCollectionTransfer): ExampleCollectionTransfer
    {
        return $this->getFactory()
            ->createExampleExpander()
            ->expandExampleCollection($exampleCollectionTransfer);
    }

    /**
     * {@inheritDoc}
     *
     * @api
     *
     * @param \Generated\Shared\Transfer\ExampleCriteriaTransfer $exampleCriteriaTransfer
     *
     * @return \Generated\Shared\Transfer\ExampleCollectionTransfer
     */
    public function getExampleCollection(ExampleCriteriaTransfer $exampleCriteriaTransfer): ExampleCollectionTransfer
    {
        return //
    }
}
```

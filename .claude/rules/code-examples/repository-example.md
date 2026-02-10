---
paths: "**/Zed/**/*{Repository,RepositoryInterface}.php"
---

**Repository Example**
```php

namespace [Spryker,Pyz...,OrganisationNamespace]\Zed\ExampleModule\Persistence;

use Spryker\Zed\Kernel\Persistence\AbstractRepository;

// use Spryker\Zed\ExampleModule\Persistence\ExampleModuleRepository as SprykerExampleModuleRepository; if extending from Spryker implementation on project level

/**
 * @method \[Spryker,Pyz...,OrganisationNamespace]\Zed\[ExampleModule]\Persistence\ExampleModulePersistenceFactory getFactory() // Factory must be present to access Config, Query, Mapper
 */
class ExampleModuleRepository extends AbstractRepository implements ExampleModuleRepositoryInterface //
{
    //Prefer using Transfer objects over primitives for parameters and return types for extensibility.
    // Transfer objects allow adding new fields without breaking existing method signatures.

    public function getExampleCollection(ExampleCriteriaTransfer $exampleCriteriaTransfer): ExampleCollectionTransfer
    {
        $exampleConfig = $this->getFactory()->getConfig()->getExampleConfig(); // use Factory to get Config

        $exampleQuery = $this->getFactory()->createExampleModuleQuery(); // use Factory to create Query

        $exampleQuery = $this->applyExampleFilters($exampleQuery, $exampleCriteriaTransfer);

        $exampleEntities = $exampleQuery->find();

        $exampleCollectionTransfer = new ExampleCollectionTransfer();

        foreach ($exampleEntities as $exampleEntity) {
            $exampleTransfer = $this->getFactory()->createExampleMapper() // use Factory to create Mapper
                ->mapExampleEntityToExampleTransfer($exampleEntity, new ExampleTransfer());

            $exampleCollectionTransfer->addExample($exampleTransfer);
        }

        return $exampleCollectionTransfer;
    }
}
```

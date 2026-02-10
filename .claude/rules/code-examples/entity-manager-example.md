---
paths: "**/Zed/**/*{EntityManager,EntityManagerInterface}.php"
---


**EntityManager Example**
```php
use Spryker\Zed\Kernel\Persistence\AbstractEntityManager;

// use Spryker\Zed\ExampleModule\Persistence\ExampleModuleEntityManager as SprykerExampleModuleEntityManager; if extending from Spryker implementation on project level

/**
 * @method \[Spryker,Pyz...,OrganisationNamespace]\Zed\[ExampleModule]\Persistence\ExampleModulePersistenceFactory getFactory() // Factory must be present to access Config, Query, Mapper
 */
class ExampleModuleEntityManager extends AbstractEntityManager implements ExampleModuleEntityManagerInterface
{
    // Prefer using Transfer objects over primitives for parameters and return types for extensibility.
    // Transfer objects allow adding new fields without breaking existing method signatures.

    public function createExampleCollection(
        ExampleCollectionRequestTransfer $exampleCollectionRequestTransfer
    ): ExampleCollectionResponseTransfer {
        $exampleCollectionResponseTransfer = new ExampleCollectionResponseTransfer();

        foreach ($exampleCollectionRequestTransfer->getExamples() as $exampleTransfer) {
            $exampleTransfer->requireFirstExampleProperty()
                ->requireSecondExampleProperty();

            $exampleEntity = $this->getFactory() // use Factory to create Query
                ->createExampleQuery()
                ->filterByExampleUuid($exampleTransfer->getExampleUuid())
                ->findOneOrCreate();

            // If needed new SpyExample() can be created directly without Query
            // $exampleEntity = new SpyExample();

            $exampleEntity = $exampleEntity->fromArray($exampleTransfer->toArray());

            $exampleEntity->save();

            $exampleTransfer->setIdexample($exampleEntity->getIdExample());

            // If needed, use Mapper to map Entity back to Transfer
            // $exampleTransfer = $this->getFactory() // use Factory to create Mapper
            //     ->createExampleMapper()
            //     ->mapExampleEntityToExampleTransfer($exampleEntity, $exampleTransfer);

            $exampleCollectionResponseTransfer->addExample($exampleTransfer);
        }

        return $exampleCollectionResponseTransfer;
    }
}
```

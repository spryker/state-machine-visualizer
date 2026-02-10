---
paths: "**/Zed/**/*{PersistenceFactory}.php"
---

**Persistence Factory Example**
```php

namespace [Spryker,Pyz...,OrganisationNamespace]\Zed\ExampleModule\Persistence;

use Orm\Zed\Customer\Persistence\SpyCustomerQuery;
use Orm\Zed\User\Persistence\SpyUserQuery;
use Spryker\Zed\ExampleMapper\ExampleMapperDependencyProvider;
use Spryker\Zed\ExampleMapper\Persistence\Propel\Mapper\ExampleMapperMapper;
use Spryker\Zed\ExampleMapper\Persistence\Propel\Mapper\ExampleMapperMapperInterface;
use Spryker\Zed\Kernel\Persistence\AbstractPersistenceFactory;

// use Spryker\Zed\ExampleModule\Persistence\ExampleModulePersistenceFactory as SprykerExampleModulePersistenceFactory; if extending from Spryker implementation on project level

/**
 * @method \[Spryker,Pyz...,OrganisationNamespace]\Zed\[ExampleModule]\ExampleModuleConfig getConfig() // Config must be present to access module configuration
 * @method \[Spryker,Pyz...,OrganisationNamespace]\Zed\[ExampleModule]\Persistence\ExampleModuleRepositoryInterface getRepository() // Repository must be present to access Repository methods
 * @method \[Spryker,Pyz...,OrganisationNamespace]\Zed\[ExampleModule]\Persistence\ExampleModuleEntityManager getEntityManager() // EntityManager must be present to access EntityManager methods
 */
class ExampleModulePersistenceFactory extends AbstractPersistenceFactory
{
    public function getExternalFacade(): ExteranalFacadeInterface
    {
        return $this->getProvidedDependency(ExampleModuleDependencyProvider::FACADE_EXTERNAL);
    }

    public function getExternalModuleQuery()
    {
        return $this->getProvidedDependency(ExampleModuleDependencyProvider::PROPEL_QUERY_EXTERNAL_MODULE); // For example, SpyUserQuery, that does not belong to this module
    }

    public function createExampleMapper(): ExampleMapperInterface
    {
        return new ExampleMapper();
    }

    public function createExampleModuleQuery(): SpyExampleQuery
    {
        return SpyExampleQuery::create();
    }
}
```

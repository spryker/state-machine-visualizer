---
paths: "**/Zed/**/Business/*BusinessFactory.php"
---

**Business Factory Example**
```php

namespace [Spryker,Pyz...,OrganisationNamespace]\Zed\ExampleModule\Business;

use Spryker\Zed\ExampleModule\Business\Creator\ExampleCreator;
use Spryker\Zed\ExampleModule\Business\Creator\ExampleCreatorInterface;
use Spryker\Zed\ExampleModule\Business\Expander\ExampleExpander;
use Spryker\Zed\ExampleModule\Business\Expander\ExampleExpanderInterface;
use Spryker\Zed\ExampleModule\Business\Reader\ExampleReader;
use Spryker\Zed\ExampleModule\Business\Reader\ExampleReaderInterface;
use Spryker\Zed\ExampleModule\Business\Updater\ExampleUpdater;
use Spryker\Zed\ExampleModule\Business\Updater\ExampleUpdaterInterface;
use Spryker\Zed\ExampleModule\Business\Validator\ExampleValidator;
use Spryker\Zed\ExampleModule\Business\Validator\ExampleValidatorInterface;
use Spryker\Zed\ExampleModule\Dependency\Facade\ExampleModuleToExternalFacadeInterface;
use Spryker\Zed\ExampleModule\ExampleModuleDependencyProvider;
use Spryker\Zed\Kernel\Business\AbstractBusinessFactory;

// use Spryker\Zed\ExampleModule\Business\ExampleModuleBusinessFactory as SprykerExampleModuleBusinessFactory; if extending from Spryker implementation on project level

/**
 * @method \[Spryker,Pyz...,OrganisationNamespace]\Zed\ExampleModule\ExampleModuleConfig getConfig()
 * @method \[Spryker,Pyz...,OrganisationNamespace]\Zed\ExampleModule\Persistence\ExampleModuleRepositoryInterface getRepository()
 * @method \[Spryker,Pyz...,OrganisationNamespace]\Zed\ExampleModule\Persistence\ExampleModuleEntityManagerInterface getEntityManager()
 */
class ExampleModuleBusinessFactory extends AbstractBusinessFactory
{
    public function createExampleCreator(): ExampleCreatorInterface
    {
        return new ExampleCreator(
            $this->getEntityManager(),
            $this->createExampleValidator(),
            $this->getExternalFacade(),
            $this->getConfig(),
        );
    }

    public function createExampleReader(): ExampleReaderInterface
    {
        return new ExampleReader(
            $this->getRepository(),
            $this->createExampleExpander(),
        );
    }

    public function createExampleUpdater(): ExampleUpdaterInterface
    {
        return new ExampleUpdater(
            $this->getEntityManager(),
            $this->getRepository(),
            $this->createExampleValidator(),
            $this->getConfig(),
        );
    }

    public function createExampleExpander(): ExampleExpanderInterface
    {
        return new ExampleExpander(
            $this->getExampleExpanderPlugins(),
        );
    }

    public function createExampleValidator(): ExampleValidatorInterface
    {
        return new ExampleValidator(
            $this->getConfig(),
        );
    }

    public function getExternalFacade(): ExampleModuleToExternalFacadeInterface
    {
        return $this->getProvidedDependency(ExampleModuleDependencyProvider::FACADE_EXTERNAL);
    }

    /**
     * @return array<\Spryker\Zed\ExampleModuleExtension\Dependency\Plugin\ExampleExpanderPluginInterface>
     */
    public function getExampleExpanderPlugins(): array
    {
        return $this->getProvidedDependency(ExampleModuleDependencyProvider::PLUGINS_EXAMPLE_EXPANDER);
    }
}
```
---
paths: "**/Glue/**/*Factory.php"
---

**Glue Factory Example**
```php

namespace [Spryker,Pyz...,OrganisationNamespace]\Glue\ExampleModule;

use Spryker\Glue\ExampleModule\ExampleModuleDependencyProvider;
use Spryker\Glue\ExampleModule\Processor\Reader\ExampleReader;
use Spryker\Glue\ExampleModule\Processor\Reader\ExampleReaderInterface;
use Spryker\Glue\Kernel\AbstractFactory;

// use Spryker\Glue\ExampleModule\ExampleModuleFactory as SprykerExampleModuleFactory; if extending from Spryker implementation on project level

/**
 * @method \[Spryker,Pyz...,OrganisationNamespace]\Glue\ExampleModule\ExampleModuleConfig getConfig()
 */
class ExampleModuleFactory extends AbstractFactory
{
    public function createExampleReader(): ExampleReaderInterface
    {
        return new ExampleReader(
            $this->getExternalClient(),
            $this->createExampleMapper(),
            $this->createExampleResponseBuilder(),
            $this->getConfig()->getExampleReaderResponseFormat(),
        );
    }
    public function getExampleExpanderPlugins(): array
    {
        return $this->getProvidedDependency(ExampleModuleDependencyProvider::PLUGINS_EXAMPLE_EXPANDER);
    }
}
```

---
paths: "**/Client/**/*Factory.php"
---

**Client Factory Example**
```php

namespace [Spryker,Pyz...,OrganisationNamespace]\Client\ExampleModule;

use Spryker\Client\ExampleModule\Dependency\Client\ExampleModuleToExternalClientInterface;
use Spryker\Client\ExampleModule\Dependency\Service\ExampleModuleToExternalServiceInterface;
use Spryker\Client\ExampleModule\ExampleModuleDependencyProvider;
use Spryker\Client\ExampleModule\Reader\ExampleReader;
use Spryker\Client\ExampleModule\Reader\ExampleReaderInterface;
use Spryker\Client\ExampleModule\Writer\ExampleWriter;
use Spryker\Client\ExampleModule\Writer\ExampleWriterInterface;
use Spryker\Client\ExampleModule\Zed\ExampleModuleStub;
use Spryker\Client\ExampleModule\Zed\ExampleModuleStubInterface;
use Spryker\Client\Kernel\AbstractFactory;

// use Spryker\Client\ExampleModule\ExampleModuleFactory as SprykerExampleModuleFactory; if extending from Spryker implementation on project level

/**
 * @method \[Spryker,Pyz...,OrganisationNamespace]\Client\ExampleModule\ExampleModuleConfig getConfig()
 */
class ExampleModuleFactory extends AbstractFactory
{
    public function createExampleReader(): ExampleReaderInterface
    {
        return new ExampleReader(
            $this->createZedExampleModuleStub(),
            $this->getStorageClient(),
            $this->getConfig(),
        );
    }

    public function createZedExampleModuleStub(): ExampleModuleStubInterface
    {
        return new ExampleModuleStub(
            $this->getZedRequestClient(),
        );
    }

    public function getStorageClient(): ExampleModuleToExternalClientInterface
    {
        return $this->getProvidedDependency(ExampleModuleDependencyProvider::CLIENT_STORAGE);
    }

    public function getExampleExpanderPlugins(): array
    {
        return $this->getProvidedDependency(ExampleModuleDependencyProvider::PLUGINS_EXAMPLE_EXPANDER);
    }
}
```

---
paths: "**/Service/**/*Factory.php"
---

**Service Factory Example**
```php

namespace [Spryker,Pyz...,OrganisationNamespace]\Service\ExampleModule;

use Spryker\Service\ExampleModule\Dependency\Service\ExampleModuleToExternalServiceInterface;
use Spryker\Service\ExampleModule\ExampleModuleDependencyProvider;
use Spryker\Service\ExampleModule\Formatter\ExampleFormatter;
use Spryker\Service\ExampleModule\Formatter\ExampleFormatterInterface;
use Spryker\Service\ExampleModule\Parser\ExampleParser;
use Spryker\Service\ExampleModule\Parser\ExampleParserInterface;
use Spryker\Service\ExampleModule\Validator\ExampleValidator;
use Spryker\Service\ExampleModule\Validator\ExampleValidatorInterface;
use Spryker\Service\Kernel\AbstractServiceFactory;

// use Spryker\Service\ExampleModule\ExampleModuleServiceFactory as SprykerExampleModuleServiceFactory; if extending from Spryker implementation on project level

/**
 * @method \[Spryker,Pyz...,OrganisationNamespace]\Service\ExampleModule\ExampleModuleConfig getConfig()
 */
class ExampleModuleServiceFactory extends AbstractServiceFactory
{
    public function createExampleFormatter(): ExampleFormatterInterface
    {
        return new ExampleFormatter(
            $this->getConfig(),
            $this->getExternalService(),
        );
    }

    public function getExternalService(): ExampleModuleToExternalServiceInterface
    {
        return $this->getProvidedDependency(ExampleModuleDependencyProvider::SERVICE_EXTERNAL);
    }
}
```

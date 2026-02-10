---
paths: "**/Yves/**/*Factory.php"
---

**Yves Factory Example**
```php

namespace [Spryker,Pyz...,OrganisationNamespace]\Yves\ExampleModule;

use Spryker\Yves\ExampleModule\ExampleModuleDependencyProvider;
use Spryker\Yves\Kernel\AbstractFactory;
use Symfony\Component\Form\FormInterface;

// use Spryker\Yves\ExampleModule\ExampleModuleFactory as SprykerExampleModuleFactory; if extending from Spryker implementation on project level

/**
 * @method \[Spryker,Pyz...,OrganisationNamespace]\Yves\ExampleModule\ExampleModuleConfig getConfig()
 * @method \[Spryker,Pyz...,OrganisationNamespace]\Client\Calculation\CalculationClientInterface getClient()
 */
class ExampleModuleFactory extends AbstractFactory
{
    public function createExampleModel(): ExampleModelInterface
    {
        return new ExampleModel(
            $this->getClient(),
            $this->getConfig()->getExampleSetting(),
            $this->getExternalClient(),
        );
    }

    public function getExternalClient(): ExternalClientInterface
    {
        return $this->getProvidedDependency(ExampleModuleDependencyProvider::CLIENT_EXTERANAL);
    }
}
```

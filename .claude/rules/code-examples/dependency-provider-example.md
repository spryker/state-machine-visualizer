---
paths: "**/{Zed,Client,Glue,Yves,Service}/**/*DependencyProvider.php"
---

**Dependency Provider Example**

```php

namespace [Spryker,Pyz...,OrganisationNamespace]\Zed\ExampleModule;

use Orm\Zed\ExternalModule\Persistence\SpyExternalModuleQuery;
use Spryker\Zed\ExampleModule\Dependency\Facade\ExampleModuleToExternalFacadeBridge;
use Spryker\Zed\Kernel\AbstractBundleDependencyProvider;
use Spryker\Zed\Kernel\Container;

// use Spryker\Zed\ExampleModule\ExampleModuleDependencyProvider as SprykerExampleModuleDependencyProvider; if extending from Spryker implementation on project level

/**
 * @method \[Spryker,Pyz...,OrganisationNamespace]\Zed\[ExampleModule]\ExampleModuleConfig getConfig()
 */
class ExampleModuleDependencyProvider extends AbstractBundleDependencyProvider
{
    public const FACADE_EXTERNAL = 'FACADE_EXTERNAL';

    public const PROPEL_QUERY_EXTERNAL_MODULE = 'PROPEL_QUERY_EXTERNAL_MODULE';

    public const PLUGIN_EXAMPLE_SINGLE = 'PLUGIN_EXAMPLE_SINGLE';

    public const PLUGINS_EXAMPLE_EXPANDER = 'PLUGINS_EXAMPLE_EXPANDER';

    public function provideBusinessLayerDependencies(Container $container): Container
    {
        $container = parent::provideBusinessLayerDependencies($container);

        $container = $this->addExternalFacade($container);
        $container = $this->addExampleExpanderPlugins($container);

        return $container;
    }

    public function provideCommunicationLayerDependencies(Container $container): Container
    {
        $container = parent::provideCommunicationLayerDependencies($container);

        $container = $this->addExternalFacade($container);

        return $container;
    }

    public function providePersistenceLayerDependencies(Container $container): Container
    {
        $container = parent::providePersistenceLayerDependencies($container);

        $container = $this->addExternalModuleQuery($container);

        return $container;
    }

    protected function addExternalFacade(Container $container): Container
    {
        $container->set(static::FACADE_EXTERNAL, function (Container $container) {
            return $container->getLocator()->external()->facade(); // do not use bridges
        });

        return $container;
    }

    protected function addExternalModuleQuery(Container $container): Container
    {
        $container->set(static::PROPEL_QUERY_EXTERNAL_MODULE, $container->factory(function (): SpyExternalModuleQuery {
            return SpyExternalModuleQuery::create();
        }));

        return $container;
    }

    protected function addExampleExpanderPlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_EXAMPLE_EXPANDER, function (Container $container) {
            return $this->getExampleExpanderPlugins();
        });

        return $container;
    }

    /**
     * @return array<\Spryker\Zed\ExampleModuleExtension\Dependency\Plugin\ExampleExpanderPluginInterface>
     */
    protected function getExampleExpanderPlugins(): array
    {
        return [];
    }
}
```

**Client Layer Example**

```php

namespace [Spryker,Pyz...,OrganisationNamespace]\Client\ExampleModule;

use Spryker\Client\ExampleModule\Dependency\Client\ExampleModuleToExternalClientBridge;
use Spryker\Client\Kernel\AbstractDependencyProvider;
use Spryker\Client\Kernel\Container;

/**
 * @method \[Spryker,Pyz...,OrganisationNamespace]\Client\[ExampleModule]\ExampleModuleConfig getConfig()
 */
class ExampleModuleDependencyProvider extends AbstractDependencyProvider
{
    public function provideServiceLayerDependencies(Container $container): Container
    {
        $container = parent::provideServiceLayerDependencies($container);
        // Add dependencies here
        return $container;
    }
}
```

**Service Layer Example**

```php

namespace [Spryker,Pyz...,OrganisationNamespace]\Service\ExampleModule;

use Spryker\Service\Kernel\AbstractBundleDependencyProvider;
use Spryker\Service\Kernel\Container;

/**
 * @method \[Spryker,Pyz...,OrganisationNamespace]\Service\[ExampleModule]\ExampleModuleConfig getConfig()
 */
class ExampleModuleDependencyProvider extends AbstractBundleDependencyProvider
{
    public function provideServiceDependencies(Container $container): Container
    {
        $container = parent::provideServiceDependencies($container);
        // Add dependencies here
        return $container;
    }
}
```

**Yves Layer Example**

```php

namespace [Spryker,Pyz...,OrganisationNamespace]\Yves\ExampleModule;

use Spryker\Yves\ExampleModule\Dependency\Client\ExampleModuleToExternalClientBridge;
use Spryker\Yves\Kernel\AbstractBundleDependencyProvider;
use Spryker\Yves\Kernel\Container;

/**
 * @method \[Spryker,Pyz...,OrganisationNamespace]\Yves\[ExampleModule]\ExampleModuleConfig getConfig()
 */
class ExampleModuleDependencyProvider extends AbstractBundleDependencyProvider
{
    public function provideDependencies(Container $container): Container
    {
        $container = parent::provideDependencies($container);
        // Add dependencies here
        return $container;
    }
}
```

**Glue Layer Example**

```php

namespace [Spryker,Pyz...,OrganisationNamespace]\Glue\ExampleModule;

use Spryker\Glue\ExampleModule\Dependency\Client\ExampleModuleToExternalClientBridge;
use Spryker\Glue\Kernel\AbstractBundleDependencyProvider;
use Spryker\Glue\Kernel\Container;

/**
 * @method \[Spryker,Pyz...,OrganisationNamespace]\Glue\[ExampleModule]\ExampleModuleConfig getConfig()
 */
class ExampleModuleDependencyProvider extends AbstractBundleDependencyProvider
{
    public function provideDependencies(Container $container): Container
    {
        $container = parent::provideDependencies($container);
        // Add dependencies here

        return $container;
    }
}
```

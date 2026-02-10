---
paths: "**/Yves/**/*Plugin.php"
---

**Yves Plugin Implementation Example (Simple)**
```php

namespace [SprykerShop,Pyz...,OrganisationNamespace]\Yves\ExampleModule\Plugin;

use Generated\Shared\Transfer\ExampleTransfer;
use Spryker\Yves\Kernel\AbstractPlugin;
use [SprykerShop,Pyz...,OrganisationNamespace]\Yves\ExampleModuleExtension\Dependency\Plugin\ExampleProcessorPluginInterface;

/**
 * @method \[Spryker,Pyz...,OrganisationNamespace]\Yves\ExampleModule\ExampleModuleFactory getFactory()
 * @method \[Spryker,Pyz...,OrganisationNamespace]\Yves\ExampleModule\ExampleModuleConfig getConfig()
 */
class ExampleProcessorPlugin extends AbstractPlugin implements ExampleProcessorPluginInterface
{
    /**
     * {@inheritDoc}
     * - Processes example data.
     * - Returns processed example transfer.
     *
     * @api
     *
     * @param \Generated\Shared\Transfer\ExampleTransfer $exampleTransfer
     *
     * @return \Generated\Shared\Transfer\ExampleTransfer
     */
    public function process(ExampleTransfer $exampleTransfer): ExampleTransfer
    {
        return $this->getFactory()
            ->createExampleProcessor()
            ->process($exampleTransfer);
    }
}
```

**Yves Plugin Implementation Example (Router)**
```php

namespace [Spryker,Pyz...,OrganisationNamespace]\Yves\ExampleModule\Plugin\Router;

use Spryker\Yves\Router\Plugin\RouteProvider\AbstractRouteProviderPlugin;
use Spryker\Yves\Router\Route\RouteCollection;

class ExampleRouteProviderPlugin extends AbstractRouteProviderPlugin
{
    protected const ROUTE_EXAMPLE_INDEX = 'example-index';
    protected const ROUTE_EXAMPLE_DETAILS = 'example-details';

    /**
     * {@inheritDoc}
     *
     * @api
     *
     * @param \Spryker\Yves\Router\Route\RouteCollection $routeCollection
     *
     * @return \Spryker\Yves\Router\Route\RouteCollection
     */
    public function addRoutes(RouteCollection $routeCollection): RouteCollection
    {
        $routeCollection = $this->addExampleIndexRoute($routeCollection);
        $routeCollection = $this->addExampleDetailsRoute($routeCollection);

        return $routeCollection;
    }

    /**
     * @param \Spryker\Yves\Router\Route\RouteCollection $routeCollection
     *
     * @return \Spryker\Yves\Router\Route\RouteCollection
     */
    protected function addExampleIndexRoute(RouteCollection $routeCollection): RouteCollection
    {
        $route = $this->buildRoute('/example', 'ExampleModule', 'Index', 'indexAction');
        $routeCollection->add(static::ROUTE_EXAMPLE_INDEX, $route);

        return $routeCollection;
    }

    /**
     * @param \Spryker\Yves\Router\Route\RouteCollection $routeCollection
     *
     * @return \Spryker\Yves\Router\Route\RouteCollection
     */
    protected function addExampleDetailsRoute(RouteCollection $routeCollection): RouteCollection
    {
        $route = $this->buildRoute('/example/{id}', 'ExampleModule', 'Details', 'indexAction');
        $routeCollection->add(static::ROUTE_EXAMPLE_DETAILS, $route);

        return $routeCollection;
    }
}
```

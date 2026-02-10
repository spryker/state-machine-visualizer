---
paths: "**/Zed/**/*Controller.php"
---

**Zed Controller Example (Index with Table)**
```php

namespace [Spryker,Pyz...,OrganisationNamespace]\Zed\ExampleModule\Communication\Controller;

use Spryker\Zed\Kernel\Communication\Controller\AbstractController;

/**
 * @method \[Spryker,Pyz...,OrganisationNamespace]\Zed\ExampleModule\Business\ExampleModuleFacadeInterface getFacade()
 * @method \[Spryker,Pyz...,OrganisationNamespace]\Zed\ExampleModule\Communication\ExampleModuleCommunicationFactory getFactory()
 * @method \[Spryker,Pyz...,OrganisationNamespace]\Zed\ExampleModule\Persistence\ExampleModuleRepositoryInterface getRepository()
 */
class IndexController extends AbstractController
{
    /**
     * @return array<string, mixed>
     */
    public function indexAction(): array
    {
        $exampleTable = $this->getFactory()->createExampleTable();

        return $this->viewResponse([
            'exampleTable' => $exampleTable->render(),
        ]);
    }

    /**
     * @return \Symfony\Component\HttpFoundation\JsonResponse
     */
    public function tableAction()
    {
        $exampleTable = $this->getFactory()->createExampleTable();

        return $this->jsonResponse($exampleTable->fetchData());
    }
}
```

**Zed Controller Example (Config Access)**
```php

namespace [Spryker,Pyz...,OrganisationNamespace]\Zed\ExampleModule\Communication\Controller;

use Spryker\Zed\Kernel\Communication\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;

/**
 * @method \[Spryker,Pyz...,OrganisationNamespace]\Zed\ExampleModule\Business\ExampleModuleFacadeInterface getFacade()
 * @method \[Spryker,Pyz...,OrganisationNamespace]\Zed\ExampleModule\Communication\ExampleModuleCommunicationFactory getFactory()
 * @method \[Spryker,Pyz...,OrganisationNamespace]\Zed\ExampleModule\Persistence\ExampleModuleRepositoryInterface getRepository()
 */
class SettingsController extends AbstractController
{
    /**
     * @param \Symfony\Component\HttpFoundation\Request $request
     *
     * @return array<string, mixed>
     */
    public function indexAction(Request $request): array
    {
        $isFeatureEnabled = $this->getFactory()
            ->getConfig()
            ->isExampleFeatureEnabled();

        $defaultLimit = $this->getFactory()
            ->getConfig()
            ->getDefaultPaginationLimit();

        return $this->viewResponse([
            'isFeatureEnabled' => $isFeatureEnabled,
            'defaultLimit' => $defaultLimit,
        ]);
    }
}
```

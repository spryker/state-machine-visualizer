---
paths: "**/Yves/**/*Controller.php"
---

**Yves Controller Example (Basic Index with View)**
```php

namespace [SprykerShop,Pyz...,OrganisationNamespace]\Yves\ExampleModule\Controller;

use Spryker\Yves\Kernel\View\View;
use SprykerShop\Yves\ShopApplication\Controller\AbstractController;

/**
 * @method \[SprykerShop,Pyz...,OrganisationNamespace]\Yves\ExampleModule\ExampleModuleFactory getFactory()
 * @method \[SprykerShop,Pyz...,OrganisationNamespace]\Client\ExampleModule\ExampleModuleClientInterface getClient()
 */
class IndexController extends AbstractController
{
    protected const int ITEM_LIMIT = 10;

    public function indexAction(): View
    {
        $viewData = $this->executeIndexAction();

        return $this->view(
            $viewData,
            $this->getFactory()->getIndexPageWidgetPlugins(),
            '@ExampleModule/views/index/index.twig',
        );
    }
}
```

**Yves Controller Example (AJAX with JSON Response)**
```php

namespace [SprykerShop,Pyz...,OrganisationNamespace]\Yves\ExampleModule\Controller;

use SprykerShop\Yves\ShopApplication\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Csrf\CsrfToken;

/**
 * @method \[SprykerShop,Pyz...,OrganisationNamespace]\Yves\ExampleModule\ExampleModuleFactory getFactory()
 * @method \[SprykerShop,Pyz...,OrganisationNamespace]\Client\ExampleModule\ExampleModuleClientInterface getClient()
 */
class AjaxController extends AbstractController
{
    public function loadDataAction(Request $request): JsonResponse
    {
        $response = $this->executeLoadDataAction($request);

        return $this->jsonResponse($response);
    }
}
```

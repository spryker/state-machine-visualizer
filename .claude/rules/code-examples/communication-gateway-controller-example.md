---
paths: "**/Zed/**/*GatewayController.php"
---

**Gateway Controller Example (Using Config via Factory)**
```php

namespace [Spryker,Pyz...,OrganisationNamespace]\Zed\ExampleModule\Communication\Controller;

use Generated\Shared\Transfer\ExampleResponseTransfer;
use Generated\Shared\Transfer\ExampleTransfer;
use Spryker\Zed\Kernel\Communication\Controller\AbstractGatewayController;

/**
 * @method \[Spryker,Pyz...,OrganisationNamespace]\Zed\ExampleModule\Business\ExampleModuleFacadeInterface getFacade()
 * @method \[Spryker,Pyz...,OrganisationNamespace]\Zed\ExampleModule\Communication\ExampleModuleCommunicationFactory getFactory()
 * @method \[Spryker,Pyz...,OrganisationNamespace]\Zed\ExampleModule\Persistence\ExampleModuleRepositoryInterface getRepository()
 */
class GatewayController extends AbstractGatewayController
{
    /**
     * @param \Generated\Shared\Transfer\ExampleTransfer $exampleTransfer
     *
     * @return \Generated\Shared\Transfer\ExampleResponseTransfer
     */
    public function createAction(ExampleTransfer $exampleTransfer): ExampleResponseTransfer
    {
        if (!$this->getFactory()->getConfig()->isExampleFeatureEnabled()) {
            return (new ExampleResponseTransfer())
                ->setIsSuccess(false)
                ->addMessage('Example feature is disabled');
        }

        return $this->getFacade()->createExample($exampleTransfer);
    }
}
```

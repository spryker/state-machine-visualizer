---
paths: "**/Glue/**/*Plugin.php"
---

**Glue Plugin Implementation Example (Validator)**
```php

namespace [Spryker,Pyz...,OrganisationNamespace]\Glue\ExampleModule\Plugin\GlueApplication;

use Generated\Shared\Transfer\RestErrorCollectionTransfer;
use Spryker\Glue\GlueApplication\Rest\Request\Data\RestRequestInterface;
use Spryker\Glue\GlueApplicationExtension\Dependency\Plugin\RestRequestValidatorPluginInterface;
use Spryker\Glue\Kernel\AbstractPlugin;

/**
 * @method \[Spryker,Pyz...,OrganisationNamespace]\Glue\ExampleModule\ExampleModuleFactory getFactory()
 */
class ExampleRestRequestValidatorPlugin extends AbstractPlugin implements RestRequestValidatorPluginInterface
{
    /**
     * {@inheritDoc}
     * - Validates example data passed via request.
     * - Returns error collection if validation fails.
     *
     * @api
     *
     * @param \Symfony\Component\HttpFoundation\Request $httpRequest
     * @param \Spryker\Glue\GlueApplication\Rest\Request\Data\RestRequestInterface $restRequest
     *
     * @return \Generated\Shared\Transfer\RestErrorCollectionTransfer|null
     */
    public function validate(Request $httpRequest, RestRequestInterface $restRequest): ?RestErrorCollectionTransfer
    {
        $restErrorMessageTransfer = $this->getFactory()
            ->createExampleValidator()
            ->validate($httpRequest);

        if ($restErrorMessageTransfer === null) {
            return null;
        }

        return (new RestErrorCollectionTransfer())->addRestError($restErrorMessageTransfer);
    }
}
```

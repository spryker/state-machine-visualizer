---
paths: "**/{Zed,Client,Glue,Yves,Service}/**/*Config.php"
---

**Zed Config Example**
```php

namespace [Spryker,Pyz...,OrganisationNamespace]\Zed\ExampleModule;

use Spryker\Zed\Kernel\AbstractBundleConfig;
// use Spryker\Client\Kernel\AbstractBundleConfig; for Client layer
// use Spryker\Glue\Kernel\AbstractBundleConfig; for Glue layer
// use Spryker\Yves\Kernel\AbstractBundleConfig; for Yves layer
// use Spryker\Service\Kernel\AbstractBundleConfig; for Service layer

// use Spryker\Zed\ExampleModule\ExampleModuleConfig as SprykerExampleModuleConfig; if extending from Spryker implementation on project level

/**
 * @method \[Spryker,Pyz...,OrganisationNamespace]\Shared\[ExampleModule]\ExampleModuleConfig getSharedConfig() // Optional: Only if Shared Config exists and needs to be accessed
 */
class ExampleModuleConfig extends AbstractBundleConfig
{
    protected const int DEFAULT_PAGINATION_LIMIT = 10;

    protected const string DEFAULT_STATUS = 'pending';

    /**
     * Specification:
     * - Defines default pagination limit for example module.
     * - Returns configured limit from environment or default value.
     *
     * @api
     *
     * @return int
     */
    public function getDefaultPaginationLimit(): int
    {
        return $this->get(ExampleModuleConstants::PAGINATION_LIMIT, static::DEFAULT_PAGINATION_LIMIT);
    }

    /**
     * Specification:
     * - Defines default status for example module entities.
     *
     * @api
     *
     * @return string
     */
    public function getDefaultStatus(): string
    {
        return static::DEFAULT_STATUS;
    }

    /**
     * Specification:
     * - Delegates to shared config if shared layer configuration exists.
     * - Returns whether example feature is enabled.
     *
     * @api
     *
     * @return bool
     */
    public function isExampleFeatureEnabled(): bool
    {
        return $this->getSharedConfig()->isExampleFeatureEnabled();
    }
}
```

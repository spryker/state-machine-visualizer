<?php

/**
 * This file is part of the Spryker Suite.
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

declare(strict_types = 1);

namespace Pyz\Zed\RestRequestValidator;

use Spryker\Zed\RestRequestValidator\RestRequestValidatorConfig as SprykerRestRequestValidatorConfig;

class RestRequestValidatorConfig extends SprykerRestRequestValidatorConfig
{
    /**
     * @project Only needed in internal nonsplit project, not in public split project
     *
     * @return array<string>
     */
    public function getValidationSchemaPathPattern(): array
    {
        return [
            APPLICATION_SOURCE_DIR . '/Spryker/*/src/*/Glue/*/Validation',
            APPLICATION_SOURCE_DIR . '/SprykerFeature/*/src/*/Glue/*/Validation',
            APPLICATION_SOURCE_DIR . '/Pyz/*/src/*/Glue/*/Validation',
            APPLICATION_SOURCE_DIR . '/Pyz/*/src/*/Glue/*%s/Validation',
        ];
    }
}

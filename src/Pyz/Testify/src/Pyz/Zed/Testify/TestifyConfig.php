<?php

/**
 * This file is part of the Spryker Suite.
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

declare(strict_types = 1);

namespace Pyz\Zed\Testify;

use Spryker\Zed\Testify\TestifyConfig as SprykerTestifyConfig;

class TestifyConfig extends SprykerTestifyConfig
{
    /**
     * @project Only needed in Project, not in demoshop
     *
     * @return array<string>
     */
    public function getOutputDirectoriesForCleanup(): array
    {
        $directories = [
            APPLICATION_ROOT_DIR . '/tests/_output/',
            APPLICATION_ROOT_DIR . '/tests/PyzTest/*/*/_output/',
            APPLICATION_ROOT_DIR . '/src/Spryker/*/tests/_output/',
            APPLICATION_ROOT_DIR . '/src/Spryker/*/tests/SprykerTest/*/*/_output/',
            APPLICATION_ROOT_DIR . '/src/SprykerFeature/*/tests/_output/',
            APPLICATION_ROOT_DIR . '/src/SprykerFeature/*/tests/SprykerTest/*/*/_output/',
            APPLICATION_ROOT_DIR . '/src/SprykerShop/*/tests/SprykerTest/*/*/_output/',
        ];

        $directories = array_filter($directories, 'glob');

        return $directories;
    }
}

<?php

/**
 * This file is part of the Spryker Suite.
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

declare(strict_types = 1);

namespace Pyz\Zed\DevelopmentCore;

use Spryker\Zed\DevelopmentCore\DevelopmentCoreConfig as SprykerDevelopmentCoreConfig;

class DevelopmentCoreConfig extends SprykerDevelopmentCoreConfig
{
    /**
     * @project Only needed in Project, not in demoshop
     *
     * @api
     *
     * @return array<string>
     */
    public function getPathToRepositoriesForDiff(): array
    {
        return [
            'Spryker' => APPLICATION_ROOT_DIR . '/src/Spryker/',
            'SprykerShop' => APPLICATION_ROOT_DIR . '/src/SprykerShop/',
            'SprykerFeature' => APPLICATION_ROOT_DIR . '/src/SprykerFeature/',
        ];
    }
}

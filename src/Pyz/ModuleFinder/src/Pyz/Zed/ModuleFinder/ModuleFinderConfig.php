<?php

/**
 * This file is part of the Spryker Suite.
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

declare(strict_types = 1);

namespace Pyz\Zed\ModuleFinder;

use Spryker\Zed\ModuleFinder\ModuleFinderConfig as SprykerModuleFinderConfig;

class ModuleFinderConfig extends SprykerModuleFinderConfig
{
    /**
     * @project Only needed in Project, not in demoshop
     *
     * @api
     *
     * @return array<string>
     */
    public function getPathsToInternalOrganizations(): array
    {
        $organizationPaths = [];
        foreach ($this->organizationPathFragments as $organizationPathFragment) {
            $splitDirectory = sprintf('%s/vendor/%s/', APPLICATION_ROOT_DIR, $organizationPathFragment);
            if (!is_dir($splitDirectory)) {
                continue;
            }

            $organizationPaths[] = $splitDirectory;
        }

        $nonsplitFeatureDirectory = sprintf('%s/src/Spryker/', APPLICATION_ROOT_DIR);
        if (is_dir($nonsplitFeatureDirectory)) {
            $organizationPaths[] = $nonsplitFeatureDirectory;
        }

        $nonsplitFeatureDirectory = sprintf('%s/src/SprykerShop/', APPLICATION_ROOT_DIR);
        if (is_dir($nonsplitFeatureDirectory)) {
            $organizationPaths[] = $nonsplitFeatureDirectory;
        }

        $nonsplitFeatureDirectory = sprintf('%s/src/SprykerFeature/', APPLICATION_ROOT_DIR);
        if (is_dir($nonsplitFeatureDirectory)) {
            $organizationPaths[] = $nonsplitFeatureDirectory;
        }

        return $organizationPaths;
    }
}

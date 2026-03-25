<?php

/**
 * This file is part of the Spryker Suite.
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

declare(strict_types = 1);

namespace Pyz\Zed\Development\Business;

use Pyz\Zed\Development\Business\Integration\DependencyProviderUsedPluginFinder;
use Spryker\Zed\Development\Business\DevelopmentBusinessFactory as SprykerDevelopmentBusinessFactory;
use Spryker\Zed\Development\Business\Integration\DependencyProviderUsedPluginFinderInterface;

class DevelopmentBusinessFactory extends SprykerDevelopmentBusinessFactory
{
    public function createDependencyProviderUsedPluginFinder(): DependencyProviderUsedPluginFinderInterface
    {
        return new DependencyProviderUsedPluginFinder(
            $this->getModuleFinderFacade(),
            $this->getConfig(),
        );
    }
}

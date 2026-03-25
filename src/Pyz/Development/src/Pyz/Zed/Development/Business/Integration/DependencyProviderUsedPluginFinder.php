<?php

/**
 * This file is part of the Spryker Suite.
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

declare(strict_types = 1);

namespace Pyz\Zed\Development\Business\Integration;

use Generated\Shared\Transfer\ApplicationTransfer;
use Generated\Shared\Transfer\ModuleTransfer;
use Spryker\Zed\Development\Business\Integration\DependencyProviderUsedPluginFinder as SprykerDependencyProviderUsedPluginFinder;

/**
 * @project Only needed in Project, not in demoshop
 */
class DependencyProviderUsedPluginFinder extends SprykerDependencyProviderUsedPluginFinder
{
    protected function getPath(ModuleTransfer $moduleTransfer, ApplicationTransfer $applicationTransfer): string
    {
        return sprintf(
            '%ssrc/%s/%s/src/%s/%s/%s',
            $moduleTransfer->getPath(),
            $moduleTransfer->getOrganization()->getName(),
            $moduleTransfer->getName(),
            $moduleTransfer->getOrganization()->getName(),
            $applicationTransfer->getName(),
            $moduleTransfer->getName(),
        );
    }
}

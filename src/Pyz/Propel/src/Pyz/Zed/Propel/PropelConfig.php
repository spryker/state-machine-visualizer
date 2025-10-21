<?php

/**
 * This file is part of the Spryker Suite.
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

declare(strict_types = 1);

namespace Pyz\Zed\Propel;

use Spryker\Zed\Propel\PropelConfig as SprykerPropelConfig;

class PropelConfig extends SprykerPropelConfig
{
    /**
     * @project Only needed in nonsplit projects.
     *
     * @return array<string>
     */
    public function getCorePropelSchemaPathPatterns(): array
    {
        $nonsplitDirectories = [APPLICATION_ROOT_DIR . '/src/Spryker/*/src/*/Zed/*/Persistence/Propel/Schema/'];
        $nonsplitDirectories[] = APPLICATION_ROOT_DIR . '/src/SprykerFeature/*/src/*/Zed/*/Persistence/Propel/Schema/';

        return array_merge(parent::getCorePropelSchemaPathPatterns(), $nonsplitDirectories);
    }

    /**
     * @api
     *
     * @return array<string>
     */
    public function getProjectPropelSchemaPathPatterns(): array
    {
        return [APPLICATION_SOURCE_DIR . '/Pyz/*/src/Pyz/Zed/*/Persistence/Propel/Schema/'];
    }

    /**
     * {@inheritDoc}
     *
     * @api
     *
     * @return bool
     */
    public function isSharedLoggerEnabled(): bool
    {
        return true;
    }
}

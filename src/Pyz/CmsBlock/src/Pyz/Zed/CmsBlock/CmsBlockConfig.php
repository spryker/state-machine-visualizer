<?php

/**
 * This file is part of the Spryker Suite.
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

declare(strict_types = 1);

namespace Pyz\Zed\CmsBlock;

use Spryker\Shared\CmsBlock\CmsBlockConstants;
use Spryker\Zed\CmsBlock\CmsBlockConfig as SprykerCmsBlockConfig;

class CmsBlockConfig extends SprykerCmsBlockConfig
{
    /**
     * @project Only needed in Project, not in demoshop
     *
     * @return array<string>
     */
    public function getCmsBlockTemplatePaths(): array
    {
        return [
            sprintf(
                '%s/%s/CmsBlock/src/%s/Shared/CmsBlock/Theme/%s',
                APPLICATION_SOURCE_DIR,
                $this->get(CmsBlockConstants::PROJECT_NAMESPACE),
                $this->get(CmsBlockConstants::PROJECT_NAMESPACE),
                static::THEME_NAME_DEFAULT,
            ),
        ];
    }
}

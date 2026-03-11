<?php

/**
 * This file is part of the Spryker Suite.
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

declare(strict_types = 1);

namespace Pyz\Yves\ContentNavigationWidget;

use SprykerShop\Yves\ContentNavigationWidget\ContentNavigationWidgetConfig as SprykerContentNavigationWidgetConfig;

class ContentNavigationWidgetConfig extends SprykerContentNavigationWidgetConfig
{
    public function isNavigationCacheEnabled(): bool
    {
        return true;
    }
}

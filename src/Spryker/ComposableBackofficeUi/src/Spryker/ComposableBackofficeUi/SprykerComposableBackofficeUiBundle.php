<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\ComposableBackofficeUi;

use Spryker\ComposableBackofficeUi\DependencyInjection\Compiler\ComposableBackofficeUiServicesCompilerPass;
use Symfony\Component\DependencyInjection\Compiler\PassConfig;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\HttpKernel\Bundle\Bundle;

/**
 * ComposableBackofficeUi Bundle
 *
 * Provides adapter-based UI framework abstraction for composable backoffice.
 */
class SprykerComposableBackofficeUiBundle extends Bundle
{
    public function build(ContainerBuilder $container): void
    {
        parent::build($container);

        $container->addCompilerPass(
            new ComposableBackofficeUiServicesCompilerPass(),
            PassConfig::TYPE_BEFORE_OPTIMIZATION,
            50,
        );
    }
}

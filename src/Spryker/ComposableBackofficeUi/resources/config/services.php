<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

use Spryker\Zed\ComposableBackofficeUi\Business\Adapter\AdapterFactory;
use Spryker\Zed\ComposableBackofficeUi\Business\Adapter\AdapterInterface;

return static function (ContainerConfigurator $container): void {
    $services = $container->services()
        ->defaults()
        ->autowire()
        ->autoconfigure();

    // Tag all adapters implementing AdapterInterface for auto-discovery
    $services->instanceof(AdapterInterface::class)
        ->tag('composable_backoffice_ui.adapter');

    // AdapterFactory with tagged adapters
    $services->set(AdapterFactory::class, AdapterFactory::class)
        ->arg('$adapters', tagged_iterator('composable_backoffice_ui.adapter'))
        ->public();
};

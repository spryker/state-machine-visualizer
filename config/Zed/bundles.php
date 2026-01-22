<?php

declare(strict_types = 1);

use Spryker\ComposableBackofficeUi\SprykerComposableBackofficeUiBundle;
use Spryker\FalconUi\SprykerFalconUiBundle;
use Spryker\KernelFeature\SprykerKernelFeatureBundle;
use Symfony\Bundle\FrameworkBundle\FrameworkBundle;

return [
    FrameworkBundle::class => ['all' => true],
    SprykerFalconUiBundle::class => ['all' => true],
    SprykerComposableBackofficeUiBundle::class => ['all' => true],
    SprykerKernelFeatureBundle::class => ['all' => true],
];

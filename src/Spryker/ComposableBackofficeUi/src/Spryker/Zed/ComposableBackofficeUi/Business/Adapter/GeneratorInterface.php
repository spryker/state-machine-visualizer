<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\ComposableBackofficeUi\Business\Adapter;

interface GeneratorInterface
{
    /**
     * Generates UI configuration from entity config.
     *
     * @param array<string, mixed> $config Entity configuration
     *
     * @return array<string, mixed> Generated UI configuration
     */
    public function generate(array $config): array;
}

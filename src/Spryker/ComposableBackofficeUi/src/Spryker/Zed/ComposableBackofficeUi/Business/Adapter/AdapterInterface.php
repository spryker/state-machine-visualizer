<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\ComposableBackofficeUi\Business\Adapter;

interface AdapterInterface
{
    /**
     * Returns the adapter name (e.g., 'falcon-ui', 'easy-admin').
     *
     * @return string
     */
    public function getName(): string;

    /**
     * Adapts simplified YAML configuration to framework-specific UI configuration.
     *
     * @param array<string, mixed> $config Raw entity configuration from YAML
     *
     * @return array<string, mixed> Adapted configuration for the UI framework
     */
    public function adapt(array $config): array;
}

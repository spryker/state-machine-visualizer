<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\ComposableBackofficeUi\Business;

interface ComposableBackofficeUiFacadeInterface
{
    /**
     * Specification:
     * - Maps entity configuration from simplified YAML format to UI framework-specific structure.
     * - Uses the configured UI adapter (FalconUI by default).
     * - For CRUD mode: generates UI components (table, forms, fields, actions).
     * - For custom mode: normalizes simplified syntax to framework format.
     * - Merges user-provided component overrides with generated components.
     * - Builds view.root from layout and components.
     *
     * @api
     *
     * @param array<string, mixed> $config
     *
     * @return array<string, mixed>
     */
    public function mapEntityConfig(array $config): array;
}

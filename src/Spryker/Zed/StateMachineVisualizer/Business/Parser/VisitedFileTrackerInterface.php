<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\StateMachineVisualizer\Business\Parser;

interface VisitedFileTrackerInterface
{
    public function haveVisited(string $processName): bool;

    public function markAsVisited(string $processName): void;

    public function getVisitedCount(): int;

    public function reset(): void;
}

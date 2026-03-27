<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\StateMachineVisualizer\Business\Parser;

class VisitedFileTracker implements VisitedFileTrackerInterface
{
    /**
     * @var array<string, bool>
     */
    protected array $visited = [];

    public function haveVisited(string $processName): bool
    {
        return isset($this->visited[$processName]);
    }

    public function markAsVisited(string $processName): void
    {
        $this->visited[$processName] = true;
    }

    public function getVisitedCount(): int
    {
        return count($this->visited);
    }

    public function reset(): void
    {
        $this->visited = [];
    }
}

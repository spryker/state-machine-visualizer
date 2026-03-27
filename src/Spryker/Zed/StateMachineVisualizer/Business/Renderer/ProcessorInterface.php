<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\StateMachineVisualizer\Business\Renderer;

use Generated\Shared\Transfer\StateMachineVisualizerProcessTransfer;

interface ProcessorInterface
{
    /**
     * @param array<string> $commands
     * @param array<string> $conditions
     *
     * @return array<string>
     */
    public function process(
        StateMachineVisualizerProcessTransfer $processTransfer,
        RendererContextInterface $rendererContext,
        array $commands,
        array $conditions = [],
    ): array;
}

<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\StateMachineVisualizer\Business\Renderer;

interface RendererInterface
{
    /**
     * @param array<\Generated\Shared\Transfer\StateMachineVisualizerProcessTransfer> $processTransfers
     * @param \Spryker\Zed\StateMachineVisualizer\Business\Renderer\RendererContextInterface $rendererContext
     * @param array<string> $conditions
     * @param array<string> $commands
     *
     * @return array<string, mixed>
     */
    public function render(array $processTransfers, RendererContextInterface $rendererContext, array $conditions, array $commands): array;
}

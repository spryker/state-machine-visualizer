<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\StateMachineVisualizer\Communication\Builder;

use Generated\Shared\Transfer\StateMachineVisualizerRequestTransfer;

interface ProcessVisualizerRequestBuilderInterface
{
    public function build(
        string $stateMachineType,
        string $processName,
        string $stateMachineName,
        ?string $highlightState,
    ): StateMachineVisualizerRequestTransfer;
}

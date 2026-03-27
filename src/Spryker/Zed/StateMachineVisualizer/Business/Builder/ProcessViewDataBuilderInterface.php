<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\StateMachineVisualizer\Business\Builder;

use Generated\Shared\Transfer\StateMachineVisualizerRequestTransfer;

interface ProcessViewDataBuilderInterface
{
    /**
     * @return array<string, mixed>
     */
    public function buildViewData(StateMachineVisualizerRequestTransfer $stateMachineVisualizerRequestTransfer): array;
}

<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\StateMachineVisualizer\Business;

use Generated\Shared\Transfer\StateMachineVisualizerRequestTransfer;

interface StateMachineVisualizerFacadeInterface
{
    /**
     * Specification:
     * - Parses the process XML file from the given request path recursively.
     * - Builds view data array for the process visualizer template.
     * - Sanitizes the highlighted state value against XSS.
     * - Returns view data including flowChart, config, defaultStyles, state and alternativeUrls.
     *
     * @api
     *
     * @return array<string, mixed>
     */
    public function buildViewData(StateMachineVisualizerRequestTransfer $stateMachineVisualizerRequestTransfer): array;
}

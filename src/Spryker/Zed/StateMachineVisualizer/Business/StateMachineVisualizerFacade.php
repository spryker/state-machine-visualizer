<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\StateMachineVisualizer\Business;

use Generated\Shared\Transfer\StateMachineVisualizerRequestTransfer;
use Spryker\Zed\Kernel\Business\AbstractFacade;

/**
 * @method \Spryker\Zed\StateMachineVisualizer\Business\StateMachineVisualizerBusinessFactory getFactory()
 */
class StateMachineVisualizerFacade extends AbstractFacade implements StateMachineVisualizerFacadeInterface
{
    /**
     * {@inheritDoc}
     *
     * @api
     *
     * @return array<string, mixed>
     */
    public function buildViewData(StateMachineVisualizerRequestTransfer $stateMachineVisualizerRequestTransfer): array
    {
        return $this->getFactory()
            ->createProcessViewDataBuilder()
            ->buildViewData($stateMachineVisualizerRequestTransfer);
    }
}

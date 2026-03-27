<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\StateMachineVisualizer\Communication\Controller;

use Spryker\Zed\Kernel\Communication\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;

/**
 * @method \Spryker\Zed\StateMachineVisualizer\Communication\StateMachineVisualizerCommunicationFactory getFactory()
 */
class IndexController extends AbstractController
{
    protected const string QUERY_PARAM_STATE_MACHINE_TYPE = 'state-machine-type';

    protected const string QUERY_PARAM_PROCESS = 'process';

    protected const string QUERY_PARAM_STATE_MACHINE = 'state-machine';

    protected const string QUERY_PARAM_HIGHLIGHT_STATE = 'highlight-state';

    /**
     * @return array<string, mixed>
     */
    public function renderAction(Request $request): array
    {
        $visualizerRequest = $this->getFactory()->createProcessVisualizerRequestBuilder()->build(
            (string)$request->query->get(static::QUERY_PARAM_STATE_MACHINE_TYPE, ''),
            (string)$request->query->get(static::QUERY_PARAM_PROCESS, ''),
            (string)$request->query->get(static::QUERY_PARAM_STATE_MACHINE, ''),
            $request->query->has(static::QUERY_PARAM_HIGHLIGHT_STATE)
                ? (string)$request->query->get(static::QUERY_PARAM_HIGHLIGHT_STATE)
                : null,
        );

        return $this->viewResponse($this->getFactory()->createProcessViewDataBuilder()->buildViewData($visualizerRequest));
    }
}

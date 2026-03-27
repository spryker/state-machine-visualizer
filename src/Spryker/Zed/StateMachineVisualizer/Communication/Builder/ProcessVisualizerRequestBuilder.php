<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\StateMachineVisualizer\Communication\Builder;

use Generated\Shared\Transfer\ProcessCriteriaTransfer;
use Generated\Shared\Transfer\StateMachineVisualizerRequestTransfer;
use Spryker\Zed\Oms\Business\OmsFacadeInterface;
use Spryker\Zed\StateMachine\Business\StateMachineFacadeInterface;

class ProcessVisualizerRequestBuilder implements ProcessVisualizerRequestBuilderInterface
{
    protected const string STATE_MACHINE_TYPE_OMS = 'oms';

    protected const string FORMAT_SVG = 'svg';

    protected const string FORMAT_HTML = 'html';

    protected const string URL_OMS_DRAW = '/oms/index/draw';

    protected const string URL_STATE_MACHINE_DRAW = '/state-machine/graph/draw';

    public function __construct(
        protected OmsFacadeInterface $omsFacade,
        protected StateMachineFacadeInterface $stateMachineFacade,
    ) {
    }

    public function build(
        string $stateMachineType,
        string $processName,
        string $stateMachineName,
        ?string $highlightState,
    ): StateMachineVisualizerRequestTransfer {
        $data = $stateMachineType === static::STATE_MACHINE_TYPE_OMS
            ? $this->omsFacade->getProcessData((new ProcessCriteriaTransfer())->setProcessName($processName))
            : $this->stateMachineFacade->getProcessData((new ProcessCriteriaTransfer())->setProcessName($processName)->setStateMachineName($stateMachineName));

        return (new StateMachineVisualizerRequestTransfer())
            ->setProcessPath($data->getProcessFilePath())
            ->setCommands($data->getCommands())
            ->setConditions($data->getConditions())
            ->setHighlightedState($highlightState)
            ->setAlternativeUrls($this->buildAlternativeUrls($stateMachineType, $processName, $stateMachineName, $highlightState));
    }

    /**
     * @return array<string, string>
     */
    protected function buildAlternativeUrls(
        string $stateMachineType,
        string $processName,
        string $stateMachineName,
        ?string $highlightState,
    ): array {
        $params = ['process' => $processName, 'format' => static::FORMAT_SVG];

        if ($highlightState !== null) {
            $params['state'] = $highlightState;
        }

        if ($stateMachineType === static::STATE_MACHINE_TYPE_OMS) {
            return [
                static::FORMAT_HTML => '#',
                static::FORMAT_SVG => static::URL_OMS_DRAW . '?' . http_build_query($params),
            ];
        }

        $params['state-machine'] = $stateMachineName;

        return [
            static::FORMAT_HTML => '#',
            static::FORMAT_SVG => static::URL_STATE_MACHINE_DRAW . '?' . http_build_query($params),
        ];
    }
}

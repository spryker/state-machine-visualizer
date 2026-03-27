<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\StateMachineVisualizer\Business\Renderer\Mermaid;

use Generated\Shared\Transfer\StateMachineVisualizerProcessTransfer;
use Generated\Shared\Transfer\StateMachineVisualizerStateTransfer;
use Spryker\Zed\StateMachineVisualizer\Business\Renderer\ProcessorInterface;
use Spryker\Zed\StateMachineVisualizer\Business\Renderer\RendererContextInterface;
use Spryker\Zed\StateMachineVisualizer\Business\Renderer\StyleMapperInterface;
use Spryker\Zed\StateMachineVisualizer\StateMachineVisualizerConfig;

class MermaidStateProcessor implements ProcessorInterface
{
    use NodeNameSanitizerTrait;

    protected const string HIGHLIGHT_FILL_COLOR = '#FFF59D';

    protected const string HIGHLIGHT_STROKE_COLOR = '#FF6F00';

    protected const string HIGHLIGHT_COLOR = '#000000';

    public function __construct(
        protected StyleMapperInterface $styleMapper,
        protected StateMachineVisualizerConfig $config,
    ) {
    }

    /**
     * @inheritDoc
     */
    public function process(
        StateMachineVisualizerProcessTransfer $processTransfer,
        RendererContextInterface $rendererContext,
        array $commands = [],
        array $conditions = [],
    ): array {
        if ($processTransfer->getStates()->count() === 0) {
            return [];
        }

        $stateNames = [];
        $stateNodeLines = $this->createStateNodes($processTransfer, $rendererContext, $stateNames);

        return [
            ...$this->createSubGraphHeader($processTransfer->getNameOrFail()),
            ...$stateNodeLines,
            ...$this->createStateOrderingEdges($stateNames),
            'end',
            ...$this->createStylingLines(),
        ];
    }

    /**
     * @return array<string>
     */
    protected function createSubGraphHeader(string $processName): array
    {
        $subGraphStyle = $this->config->getDefaultStyleConfig()->getSubGraphStyleOrFail();

        return [
            sprintf('subgraph %s', $processName),
            sprintf(
                'style %s fill:%s,stroke:%s,stroke-width:%spx',
                $processName,
                $subGraphStyle->getBackgroundColor(),
                $subGraphStyle->getBorderColor(),
                $subGraphStyle->getBorderWidth(),
            ),
            'direction TB',
        ];
    }

    /**
     * @param array<string> $stateNames Populated with sanitized state names in declaration order
     *
     * @return array<string>
     */
    protected function createStateNodes(
        StateMachineVisualizerProcessTransfer $processTransfer,
        RendererContextInterface $rendererContext,
        array &$stateNames,
    ): array {
        $lines = [];
        $startStateName = $rendererContext->getStates() === [] ? $this->resolveStartState($processTransfer) : null;

        foreach ($processTransfer->getStates() as $stateMachineVisualizerStateTransfer) {
            $stateName = $stateMachineVisualizerStateTransfer->getNameOrFail();
            $sanitizedName = $this->sanitizeNode($stateName);
            $rendererContext->addState($sanitizedName);
            $stateNames[] = $sanitizedName;

            $lines[] = sprintf('%s["%s"]', $sanitizedName, $this->buildStateLabel($stateMachineVisualizerStateTransfer, $rendererContext));
            $lines[] = sprintf('class %s stateNode', $sanitizedName);

            if ($stateName === $startStateName) {
                $lines[] = $this->styleMapper->mapStyle($sanitizedName, 'initial');
            }
        }

        return $lines;
    }

    protected function resolveStartState(StateMachineVisualizerProcessTransfer $processTransfer): ?string
    {
        $targetStates = [];
        $sourceStates = [];

        foreach ($processTransfer->getTransitions() as $transition) {
            $targetStates[$transition->getTargetOrFail()] = true;
            $sourceStates[$transition->getSourceOrFail()] = true;
        }

        foreach ($processTransfer->getStates() as $state) {
            $stateName = $state->getNameOrFail();

            if (!isset($targetStates[$stateName]) && isset($sourceStates[$stateName])) {
                return $stateName;
            }
        }

        foreach ($processTransfer->getStates() as $state) {
            if ($state->getNameOrFail() === 'new') {
                return 'new';
            }
        }

        return null;
    }

    protected function buildStateLabel(
        StateMachineVisualizerStateTransfer $stateMachineVisualizerStateTransfer,
        RendererContextInterface $rendererContext,
    ): string {
        $stateName = $stateMachineVisualizerStateTransfer->getNameOrFail();
        $displayName = sprintf('<span>%s</span>', $stateName);

        $extras = [];

        if ($stateMachineVisualizerStateTransfer->getIsReserved() === true) {
            $extras[] = '🔒';
        }

        $flagLines = array_map(
            fn (string $flag): string => sprintf('<small style="color:#333">🚩 %s</small>', $flag),
            $stateMachineVisualizerStateTransfer->getFlags(),
        );

        $extras = array_merge($extras, $flagLines);

        if ($extras === []) {
            return $displayName;
        }

        return $displayName . '<br>' . implode('<br>', $extras);
    }

    /**
     * @param array<string> $stateNames
     *
     * @return array<string>
     */
    protected function createStateOrderingEdges(array $stateNames): array
    {
        $lines = [];

        $count = count($stateNames) - 1;

        for ($i = 0; $i < $count; $i++) {
            $lines[] = sprintf('%s ~~~ %s', $stateNames[$i], $stateNames[$i + 1]);
        }

        return $lines;
    }

    /**
     * @return array<string>
     */
    protected function createStylingLines(): array
    {
        $happyPathColor = $this->config->getDefaultStyleConfig()->getHappyPathStyleOrFail()->getColor();

        return [
            sprintf(
                'classDef animatedPath stroke:%s,stroke-width:2px;',
                $happyPathColor,
            ),
            'classDef stateNode stroke-width:2px;',
            'classDef dashedPath stroke-dasharray:8,4,stroke-width:1.5px;',
            'classDef elsePath fill:transparent,stroke:#80858a,stroke-width:0.5px;',
            sprintf(
                'classDef highlighted fill:%s,stroke:%s,color:%s;',
                static::HIGHLIGHT_FILL_COLOR,
                static::HIGHLIGHT_STROKE_COLOR,
                static::HIGHLIGHT_COLOR,
            ),
        ];
    }
}

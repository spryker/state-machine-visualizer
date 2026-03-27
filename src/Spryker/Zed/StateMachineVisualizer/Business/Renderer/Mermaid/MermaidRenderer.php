<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\StateMachineVisualizer\Business\Renderer\Mermaid;

use Spryker\Zed\StateMachineVisualizer\Business\Renderer\RendererContextInterface;
use Spryker\Zed\StateMachineVisualizer\Business\Renderer\RendererInterface;
use Spryker\Zed\StateMachineVisualizer\Business\Renderer\StyleMapperInterface;
use Spryker\Zed\StateMachineVisualizer\StateMachineVisualizerConfig;

class MermaidRenderer implements RendererInterface
{
    use NodeNameSanitizerTrait;

    public function __construct(
        protected MermaidStateProcessor $stateProcessor,
        protected MermaidTransitionProcessor $transitionProcessor,
        protected StyleMapperInterface $styleMapper,
        protected StateMachineVisualizerConfig $config,
    ) {
    }

    /**
     * @inheritDoc
     */
    public function render(array $processTransfers, RendererContextInterface $rendererContext, array $conditions, array $commands): array
    {
        $lines = ['flowchart TB'];
        $processTransfers = $this->sortProcessTransfers($processTransfers);

        foreach ($this->computeUnreachableStateIds($processTransfers) as $unreachableId) {
            $rendererContext->addUnreachableState($unreachableId);
        }

        $allStateLines = [];
        $allTransitionLines = [];

        foreach ($processTransfers as $processTransfer) {
            $decisionNodeMap = $this->transitionProcessor->resolveDecisionNodeSourceMap($processTransfer);
            $stateLines = $this->stateProcessor->process($processTransfer, $rendererContext, $commands, $conditions);
            $stateLines = $this->injectDecisionNodeOrdering($stateLines, $decisionNodeMap);
            $stateLines = $this->injectDecisionNodeDeclarations($stateLines, $decisionNodeMap);

            $allStateLines = array_merge($allStateLines, $stateLines);
            $allTransitionLines = array_merge($allTransitionLines, $this->transitionProcessor->process($processTransfer, $rendererContext, $commands, $conditions));
        }

        $lines = array_merge($lines, $allStateLines, $allTransitionLines);

        $lines = array_merge(
            $lines,
            $this->createProcessOrderingEdges($processTransfers),
            $this->createFinalStateStyles($rendererContext),
            $this->createFailedStateStyles($rendererContext),
            $this->createObsoleteStateStyles($rendererContext),
            $this->createUnreachableStateStyles($rendererContext),
            $this->createHappyPathClassAssignments(),
            $this->createDashedClassAssignments(),
            $this->createElseClassAssignments(),
            $this->createUndefinedStateStyles($rendererContext, $processTransfers),
        );

        $flowChart = implode(PHP_EOL, $lines);

        return [
            'flowChart' => $flowChart,
            'config' => $this->config->getMermaidGlobalConfiguration(),
            'defaultStyles' => $this->config->getDefaultStyleConfig(),
            'debug' => false,
        ];
    }

    /**
     * @param array<\Generated\Shared\Transfer\StateMachineVisualizerProcessTransfer> $processTransfers
     *
     * @return array<\Generated\Shared\Transfer\StateMachineVisualizerProcessTransfer>
     */
    protected function sortProcessTransfers(array $processTransfers): array
    {
        if (count($processTransfers) <= 1) {
            return $processTransfers;
        }

        $mainProcess = $processTransfers[0];
        $subProcesses = array_slice($processTransfers, 1);
        $stateToSubprocessIndex = [];

        foreach ($subProcesses as $subIndex => $process) {
            foreach ($process->getStates() as $state) {
                $stateToSubprocessIndex[$this->sanitizeNode($state->getNameOrFail())] = $subIndex;
            }
        }

        $firstReferenceBySubprocess = array_fill(0, count($subProcesses), PHP_INT_MAX);

        foreach ($mainProcess->getStates() as $stateIndex => $mainState) {
            $mainStateName = $this->sanitizeNode($mainState->getNameOrFail());

            foreach ($mainProcess->getTransitions() as $transition) {
                if ($this->sanitizeNode($transition->getSourceOrFail()) !== $mainStateName) {
                    continue;
                }

                $targetName = $this->sanitizeNode($transition->getTargetOrFail());

                if (!isset($stateToSubprocessIndex[$targetName])) {
                    continue;
                }

                $subIndex = $stateToSubprocessIndex[$targetName];
                $firstReferenceBySubprocess[$subIndex] = min($firstReferenceBySubprocess[$subIndex], $stateIndex);
            }
        }

        array_multisort($firstReferenceBySubprocess, SORT_ASC, $subProcesses);

        return array_merge([$mainProcess], $subProcesses);
    }

    /**
     * @param array<\Generated\Shared\Transfer\StateMachineVisualizerProcessTransfer> $processTransfers
     *
     * @return array<string>
     */
    protected function createProcessOrderingEdges(array $processTransfers): array
    {
        $lines = [];
        $prevFirstNode = null;

        foreach ($processTransfers as $processTransfer) {
            $states = $processTransfer->getStates();

            if ($states->count() === 0) {
                continue;
            }

            $firstNode = $this->sanitizeNode($states->offsetGet(0)->getNameOrFail());
            $lastNode = $this->sanitizeNode($states->offsetGet($states->count() - 1)->getNameOrFail());

            if ($firstNode !== $lastNode) {
                $lines[] = sprintf('%s ~~~ %s', $firstNode, $lastNode);
            }

            if ($prevFirstNode !== null) {
                $lines[] = sprintf('%s ~~~ %s', $prevFirstNode, $firstNode);
            }

            $prevFirstNode = $firstNode;
        }

        return $lines;
    }

    /**
     * @param array<string> $stateLines
     * @param array<string, array<string>> $decisionNodeMap source state ID => list of decision node IDs
     *
     * @return array<string>
     */
    protected function injectDecisionNodeOrdering(array $stateLines, array $decisionNodeMap): array
    {
        if ($decisionNodeMap === []) {
            return $stateLines;
        }

        $result = [];

        foreach ($stateLines as $line) {
            if (!str_contains($line, ' ~~~ ')) {
                $result[] = $line;

                continue;
            }

            [$left, $right] = explode(' ~~~ ', $line, 2);

            if (!isset($decisionNodeMap[$left])) {
                $result[] = $line;

                continue;
            }

            $decisionIds = $decisionNodeMap[$left];
            $result[] = sprintf('%s ~~~ %s', $left, $decisionIds[0]);

            $countItems = count($decisionIds);
            for ($i = 0; $i < $countItems - 1; $i++) {
                $result[] = sprintf('%s ~~~ %s', $decisionIds[$i], $decisionIds[$i + 1]);
            }

            $result[] = sprintf('%s ~~~ %s', $decisionIds[count($decisionIds) - 1], $right);
        }

        return $result;
    }

    /**
     * @param array<string> $stateLines
     * @param array<string, array<string>> $decisionNodeMap source state ID => list of decision node IDs
     *
     * @return array<string>
     */
    protected function injectDecisionNodeDeclarations(array $stateLines, array $decisionNodeMap): array
    {
        if ($decisionNodeMap === []) {
            return $stateLines;
        }

        $result = [];

        foreach ($stateLines as $line) {
            $result[] = $line;

            foreach ($decisionNodeMap as $sourceId => $decisionIds) {
                if (!str_starts_with($line, sprintf('%s[', $sourceId))) {
                    continue;
                }

                foreach ($decisionIds as $decisionId) {
                    $result[] = sprintf('%s{ }', $decisionId);
                }
            }
        }

        return $result;
    }

    /**
     * @return array<string>
     */
    protected function createFinalStateStyles(RendererContextInterface $rendererContext): array
    {
        $finalStates = array_diff(
            $rendererContext->getTransitionStates(),
            $rendererContext->getNonFinalStates(),
        );

        return array_map(
            fn (string $state) => $this->styleMapper->mapStyle($state, 'final'),
            $finalStates,
        );
    }

    /**
     * @return array<string>
     */
    protected function createFailedStateStyles(RendererContextInterface $rendererContext): array
    {
        $failedStates = array_filter(
            $rendererContext->getTransitionStates(),
            fn (string $state) => str_ends_with($state, 'failed'),
        );

        return array_map(
            fn (string $state) => $this->styleMapper->mapStyle($state, 'failed'),
            $failedStates,
        );
    }

    /**
     * @return array<string>
     */
    protected function createObsoleteStateStyles(RendererContextInterface $rendererContext): array
    {
        $obsoleteStates = array_diff(
            $rendererContext->getStates(),
            $rendererContext->getTransitionStates(),
        );

        return array_map(
            fn (string $state) => $this->styleMapper->mapStyle($state, 'obsolete'),
            $obsoleteStates,
        );
    }

    /**
     * @return array<string>
     */
    protected function createHappyPathClassAssignments(): array
    {
        return array_map(
            fn (string $id): string => sprintf('class %s animatedPath', $id),
            $this->transitionProcessor->getHappyPathLineIds(),
        );
    }

    /**
     * @return array<string>
     */
    protected function createDashedClassAssignments(): array
    {
        return array_map(
            fn (string $id): string => sprintf('class %s dashedPath', $id),
            $this->transitionProcessor->getDashedLineIds(),
        );
    }

    /**
     * @return array<string>
     */
    protected function createElseClassAssignments(): array
    {
        return array_map(
            fn (string $id): string => sprintf('class %s elsePath', $id),
            $this->transitionProcessor->getElseLineIds(),
        );
    }

    /**
     * @return array<string>
     */
    protected function createUnreachableStateStyles(RendererContextInterface $rendererContext): array
    {
        return array_map(
            fn (string $state) => $this->styleMapper->mapStyle($state, 'unreachable'),
            $rendererContext->getUnreachableStates(),
        );
    }

    /**
     * @param array<\Generated\Shared\Transfer\StateMachineVisualizerProcessTransfer> $processTransfers
     *
     * @return array<string>
     */
    protected function createUndefinedStateStyles(RendererContextInterface $rendererContext, array $processTransfers): array
    {
        $allDefinedStateIds = $this->collectAllStateIds($processTransfers);
        $sanitizedToOriginal = $this->buildSanitizedToOriginalStateMap($processTransfers);
        $lines = [];

        foreach ($rendererContext->getTransitionStates() as $stateId) {
            if (isset($allDefinedStateIds[$stateId])) {
                continue;
            }

            $originalName = $sanitizedToOriginal[$stateId] ?? $stateId;
            $lines[] = sprintf('%s["%s<br><small style=\'color:#FF0000\'>not defined</small>"]', $stateId, $originalName);
            $lines[] = sprintf('style %s stroke:#FF0000,stroke-width:2px,color:#2C3E50', $stateId);
        }

        return $lines;
    }

    /**
     * @param array<\Generated\Shared\Transfer\StateMachineVisualizerProcessTransfer> $processTransfers
     *
     * @return array<string, string> sanitized state ID => original state name
     */
    protected function buildSanitizedToOriginalStateMap(array $processTransfers): array
    {
        $map = [];

        foreach ($processTransfers as $processTransfer) {
            foreach ($processTransfer->getTransitions() as $transition) {
                $source = $transition->getSourceOrFail();
                $target = $transition->getTargetOrFail();
                $map[$this->sanitizeNode($source)] = $source;
                $map[$this->sanitizeNode($target)] = $target;
            }
        }

        return $map;
    }

    /**
     * @param array<\Generated\Shared\Transfer\StateMachineVisualizerProcessTransfer> $processTransfers
     *
     * @return array<string>
     */
    protected function computeUnreachableStateIds(array $processTransfers): array
    {
        $allStateIds = $this->collectAllStateIds($processTransfers);
        $adjacency = $this->buildTransitionAdjacency($processTransfers);
        $entryId = $this->resolveEntryStateId($processTransfers);

        if ($entryId === null) {
            return [];
        }

        $visited = $this->runBreadthFirstSearch($entryId, $adjacency);

        return array_values(array_diff_key($allStateIds, $visited));
    }

    /**
     * @param array<\Generated\Shared\Transfer\StateMachineVisualizerProcessTransfer> $processTransfers
     *
     * @return array<string, string>
     */
    protected function collectAllStateIds(array $processTransfers): array
    {
        $allStateIds = [];

        foreach ($processTransfers as $processTransfer) {
            foreach ($processTransfer->getStates() as $state) {
                $id = $this->sanitizeNode($state->getNameOrFail());
                $allStateIds[$id] = $id;
            }
        }

        return $allStateIds;
    }

    /**
     * @param array<\Generated\Shared\Transfer\StateMachineVisualizerProcessTransfer> $processTransfers
     *
     * @return array<string, array<string>>
     */
    protected function buildTransitionAdjacency(array $processTransfers): array
    {
        $adjacency = [];

        foreach ($processTransfers as $processTransfer) {
            $grouped = [];

            foreach ($processTransfer->getTransitions() as $transition) {
                $from = $this->sanitizeNode($transition->getSourceOrFail());
                $to = $this->sanitizeNode($transition->getTargetOrFail());

                if ($from === $to) {
                    continue;
                }

                $eventName = $transition->getEvent()?->getName() ?? '';
                $grouped[$from][$eventName][] = $transition;
            }

            foreach ($grouped as $from => $eventGroups) {
                foreach ($eventGroups as $transitions) {
                    $hasCondition = false;

                    foreach ($transitions as $transition) {
                        if (($transition->getCondition() ?? '') !== '') {
                            $hasCondition = true;

                            break;
                        }
                    }

                    if (!$hasCondition) {
                        $adjacency[$from][] = $this->sanitizeNode($transitions[0]->getTargetOrFail());

                        continue;
                    }

                    foreach ($transitions as $transition) {
                        $adjacency[$from][] = $this->sanitizeNode($transition->getTargetOrFail());
                    }
                }
            }
        }

        return $adjacency;
    }

    /**
     * @param array<\Generated\Shared\Transfer\StateMachineVisualizerProcessTransfer> $processTransfers
     */
    protected function resolveEntryStateId(array $processTransfers): ?string
    {
        if ($processTransfers === [] || $processTransfers[0]->getStates()->count() === 0) {
            return null;
        }

        return $this->sanitizeNode($processTransfers[0]->getStates()->offsetGet(0)->getNameOrFail());
    }

    /**
     * @param array<string, array<string>> $adjacency
     *
     * @return array<string, string>
     */
    protected function runBreadthFirstSearch(string $entryId, array $adjacency): array
    {
        $visited = [];
        $queue = [$entryId];

        while ($queue !== []) {
            $current = array_shift($queue);

            if (isset($visited[$current])) {
                continue;
            }

            $visited[$current] = $current;

            foreach ($adjacency[$current] ?? [] as $neighbor) {
                if (!isset($visited[$neighbor])) {
                    $queue[] = $neighbor;
                }
            }
        }

        return $visited;
    }
}

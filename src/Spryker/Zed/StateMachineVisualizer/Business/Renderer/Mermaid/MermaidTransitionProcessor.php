<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\StateMachineVisualizer\Business\Renderer\Mermaid;

use Generated\Shared\Transfer\StateMachineVisualizerEventTransfer;
use Generated\Shared\Transfer\StateMachineVisualizerProcessTransfer;
use Generated\Shared\Transfer\StateMachineVisualizerTransitionTransfer;
use Spryker\Zed\StateMachineVisualizer\Business\Renderer\ProcessorInterface;
use Spryker\Zed\StateMachineVisualizer\Business\Renderer\RendererContextInterface;

class MermaidTransitionProcessor implements ProcessorInterface
{
    use NodeNameSanitizerTrait;

    /**
     * @var array<string>
     */
    protected array $happyPathLineIds = [];

    /**
     * @var array<string>
     */
    protected array $dashedLineIds = [];

    /**
     * @var array<string>
     */
    protected array $elseLineIds = [];

    protected function generateEdgeId(): string
    {
        return bin2hex(random_bytes(4));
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
        $lines = [];
        $ownStateIds = $this->collectOwnStateIds($processTransfer);

        foreach ($this->groupTransitionsBySource($processTransfer) as $from => $transitions) {
            foreach ($transitions as $transition) {
                $rendererContext->addTransitionState($from);
                $rendererContext->addTransitionState($this->sanitizeNode($transition->getTargetOrFail()));
                $rendererContext->addNonFinalState($from);
            }

            [$selfLoops, $nonSelfLoops] = $this->separateSelfLoops($from, $transitions);

            if (count($selfLoops) > 0) {
                $labels = array_filter(array_map(fn ($t) => $this->buildEventLabel($t->getEvent(), $commands), $selfLoops));
                $combinedLabel = implode('<br>', $labels);
                $allEventless = array_reduce($selfLoops, fn (bool $carry, $t) => $carry && ($t->getEvent() === null || ($t->getEvent()->getName() ?? '') === ''), true);
                $combinedLabel = $this->appendDuplicateMarkerIfNeeded($combinedLabel, $selfLoops);

                if ($allEventless) {
                    $id = $this->generateEdgeId();
                    $this->dashedLineIds[] = $id;
                    $lines[] = $combinedLabel !== ''
                        ? sprintf('%s %s@-. %s -.-> %s', $from, $id, $combinedLabel, $from)
                        : sprintf('%s %s@-. 🔁 -.-> %s', $from, $id, $from);
                } elseif ($combinedLabel !== '') {
                    $lines[] = sprintf('%s -- %s --> %s', $from, $combinedLabel, $from);
                } else {
                    $lines[] = sprintf('%s --> %s', $from, $from);
                }
            }

            if (count($nonSelfLoops) === 0) {
                continue;
            }

            foreach ($this->groupTransitionsByEvent($nonSelfLoops) as $eventGroup) {
                if (!$this->hasAnyCondition($eventGroup)) {
                    $transition = $eventGroup[0];
                    $label = $this->buildEventLabel($transition->getEvent(), $commands);
                    $label = $this->appendDuplicateMarkerIfNeeded($label, $eventGroup);
                    $to = $this->sanitizeNode($transition->getTargetOrFail());

                    $lines[] = $from . $this->determineArrow($transition, $label) . $to;

                    continue;
                }

                [$conditionTransitions, $elseTransition] = $this->separateConditionAndElseTransitions($eventGroup);
                $lines = array_merge($lines, $this->buildDecisionLines($from, $conditionTransitions, $elseTransition, $ownStateIds, $commands, $processTransfer->getNameOrFail(), $conditions));
            }
        }

        return $lines;
    }

    /**
     * @param array<\Generated\Shared\Transfer\StateMachineVisualizerTransitionTransfer> $conditionTransitions
     * @param array<string> $ownStateIds
     * @param array<string, string> $commands
     * @param array<string, string> $conditions
     *
     * @return array<string>
     */
    protected function buildDecisionLines(
        string $from,
        array $conditionTransitions,
        ?StateMachineVisualizerTransitionTransfer $elseTransition,
        array $ownStateIds,
        array $commands,
        string $processName = '',
        array $conditions = [],
    ): array {
        if ($elseTransition === null) {
            return $this->buildPlainConditionArrows($from, $conditionTransitions, $commands, $conditions);
        }

        usort($conditionTransitions, function (StateMachineVisualizerTransitionTransfer $a, StateMachineVisualizerTransitionTransfer $b): int {
            $aHappy = $a->getIsHappy() === true;
            $bHappy = $b->getIsHappy() === true;

            if ($aHappy !== $bHappy) {
                return $bHappy <=> $aHappy;
            }

            return strcmp($a->getCondition() ?? '', $b->getCondition() ?? '');
        });

        $isOwnState = in_array($from, $ownStateIds, true);
        $incomingLabel = $this->resolveCommonEventLabel($conditionTransitions, $commands);
        $isDashed = $conditionTransitions[0]->getEvent() === null || ($conditionTransitions[0]->getEvent()->getName() ?? '') === '';
        $diamondId = $this->buildConditionDiamondId($from, $processName, $isDashed ? 'pd' : 'd');
        $isElseDashed = $elseTransition->getEvent() === null || ($elseTransition->getEvent()->getName() ?? '') === '';

        $lines = [];

        if ($isDashed) {
            foreach ($conditionTransitions as $i => $transition) {
                $to = $this->sanitizeNode($transition->getTargetOrFail());
                $conditionLabel = $this->buildConditionLabel($transition->getCondition() ?? '', $conditions);
                $label = $i === 0 && $incomingLabel !== '' ? $incomingLabel . '<br>' . $conditionLabel : $conditionLabel;

                $lines[] = sprintf('%s%s%s', $from, $this->determineArrow($transition, $label), $to);
            }

            $elseTo = $this->sanitizeNode($elseTransition->getTargetOrFail());
            $id = $this->generateEdgeId();
            $this->elseLineIds[] = $id;
            $this->dashedLineIds[] = $id;
            $lines[] = sprintf('%s %s@-. 🔁 else -.-> %s', $from, $id, $elseTo);

            return $lines;
        }

        if (!$isOwnState) {
            $lines[] = sprintf('%s{ }', $diamondId);
        }

        $lines[] = sprintf('%s%s%s', $from, $this->determinePlainConnector($conditionTransitions[0], $incomingLabel), $diamondId);

        foreach ($conditionTransitions as $transition) {
            $to = $this->sanitizeNode($transition->getTargetOrFail());
            $conditionLabel = $this->buildConditionLabel($transition->getCondition() ?? '', $conditions);

            $lines[] = sprintf('%s%s%s', $diamondId, $this->determineArrow($transition, $conditionLabel), $to);
        }

        $elseTo = $this->sanitizeNode($elseTransition->getTargetOrFail());
        $id = $this->generateEdgeId();
        $this->elseLineIds[] = $id;

        if ($isElseDashed) {
            $this->dashedLineIds[] = $id;
            $lines[] = sprintf('%s %s@-. 🔁 else -.-> %s', $diamondId, $id, $elseTo);

            return $lines;
        }

        $lines[] = sprintf('%s %s@-- else --> %s', $diamondId, $id, $elseTo);

        return $lines;
    }

    /**
     * @param array<\Generated\Shared\Transfer\StateMachineVisualizerTransitionTransfer> $conditionTransitions
     * @param array<string, string> $commands
     * @param array<string, string> $conditions
     *
     * @return array<string>
     */
    protected function buildPlainConditionArrows(
        string $from,
        array $conditionTransitions,
        array $commands = [],
        array $conditions = []
    ): array {
        $incomingLabel = $this->resolveCommonEventLabel($conditionTransitions, $commands);
        $lines = [];

        foreach ($conditionTransitions as $i => $transition) {
            $to = $this->sanitizeNode($transition->getTargetOrFail());
            $conditionLabel = $this->buildConditionLabel($transition->getCondition() ?? '', $conditions);
            $label = $i === 0 && $incomingLabel !== '' ? $incomingLabel . '<br>' . $conditionLabel : $conditionLabel;

            $lines[] = sprintf('%s%s%s', $from, $this->determineArrow($transition, $label), $to);
        }

        return $lines;
    }

    /**
     * @param array<\Generated\Shared\Transfer\StateMachineVisualizerTransitionTransfer> $transitions
     */
    protected function hasAnyCondition(array $transitions): bool
    {
        foreach ($transitions as $transition) {
            if ($this->hasCondition($transition)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param array<\Generated\Shared\Transfer\StateMachineVisualizerTransitionTransfer> $transitions
     *
     * @return array{0: array<\Generated\Shared\Transfer\StateMachineVisualizerTransitionTransfer>, 1: \Generated\Shared\Transfer\StateMachineVisualizerTransitionTransfer|null}
     */
    protected function separateConditionAndElseTransitions(array $transitions): array
    {
        $conditionTransitions = [];
        $elseTransition = null;

        foreach ($transitions as $transition) {
            if ($this->hasCondition($transition)) {
                $conditionTransitions[] = $transition;

                continue;
            }

            $elseTransition = $transition;
        }

        return [$conditionTransitions, $elseTransition];
    }

    protected function buildConditionDiamondId(string $from, string $processName = '', string $prefix = 'd'): string
    {
        $processPrefix = $processName !== '' ? sprintf('_%s', $this->sanitizeNode($processName)) : '';

        return sprintf('%s%s_%s', $from, $processPrefix, $prefix);
    }

    /**
     * @param array<\Generated\Shared\Transfer\StateMachineVisualizerTransitionTransfer> $transitions
     * @param array<string> $commands
     */
    protected function resolveCommonEventLabel(array $transitions, array $commands): string
    {
        $firstName = null;

        foreach ($transitions as $transition) {
            $name = $transition->getEvent()?->getName() ?? '';

            if ($firstName === null) {
                $firstName = $name;

                continue;
            }

            if ($name !== $firstName) {
                return '';
            }
        }

        if ($firstName === null || $firstName === '') {
            return '';
        }

        return $this->buildEventLabel($transitions[0]->getEvent(), $commands);
    }

    /**
     * @return array<string>
     */
    protected function collectOwnStateIds(StateMachineVisualizerProcessTransfer $processTransfer): array
    {
        $ids = [];

        foreach ($processTransfer->getStates() as $state) {
            $ids[] = $this->sanitizeNode($state->getNameOrFail());
        }

        return $ids;
    }

    protected function hasCondition(StateMachineVisualizerTransitionTransfer $stateMachineVisualizerTransitionTransfer): bool
    {
        return $stateMachineVisualizerTransitionTransfer->getCondition() !== null && $stateMachineVisualizerTransitionTransfer->getCondition() !== '';
    }

    /**
     * @return array<string, array<string>>
     */
    public function resolveDecisionNodeSourceMap(StateMachineVisualizerProcessTransfer $processTransfer): array
    {
        $ownStateIds = $this->collectOwnStateIds($processTransfer);
        $map = [];

        foreach ($this->groupTransitionsBySource($processTransfer) as $from => $transitions) {
            [, $nonSelfLoops] = $this->separateSelfLoops($from, $transitions);

            if (!in_array($from, $ownStateIds, true)) {
                continue;
            }

            foreach ($this->groupTransitionsByEvent($nonSelfLoops) as $eventGroup) {
                if (!$this->hasAnyCondition($eventGroup)) {
                    continue;
                }

                [$conditionTransitions, $elseTransition] = $this->separateConditionAndElseTransitions($eventGroup);
                $isDashed = $conditionTransitions[0]->getEvent() === null || ($conditionTransitions[0]->getEvent()->getName() ?? '') === '';

                if ($isDashed || $elseTransition === null) {
                    break;
                }

                $map[$from] = [$this->buildConditionDiamondId($from, $processTransfer->getNameOrFail())];

                break;
            }
        }

        return $map;
    }

    /**
     * @param array<\Generated\Shared\Transfer\StateMachineVisualizerTransitionTransfer> $transitions
     *
     * @return array{0: array<\Generated\Shared\Transfer\StateMachineVisualizerTransitionTransfer>, 1: array<\Generated\Shared\Transfer\StateMachineVisualizerTransitionTransfer>}
     */
    protected function separateSelfLoops(string $from, array $transitions): array
    {
        $nonSelfLoopEvents = [];

        foreach ($transitions as $transition) {
            if ($this->sanitizeNode($transition->getTargetOrFail()) === $from) {
                continue;
            }

            $eventName = $transition->getEvent()?->getName() ?? '';

            if ($eventName !== '') {
                $nonSelfLoopEvents[] = $eventName;
            }
        }

        $selfLoops = [];
        $nonSelfLoops = [];

        foreach ($transitions as $transition) {
            if ($this->sanitizeNode($transition->getTargetOrFail()) !== $from) {
                $nonSelfLoops[] = $transition;

                continue;
            }

            $eventName = $transition->getEvent()?->getName() ?? '';

            if ($eventName !== '' && in_array($eventName, $nonSelfLoopEvents, true)) {
                $nonSelfLoops[] = $transition;

                continue;
            }

            $selfLoops[] = $transition;
        }

        return [$selfLoops, $nonSelfLoops];
    }

    /**
     * @return array<string, array<\Generated\Shared\Transfer\StateMachineVisualizerTransitionTransfer>>
     */
    protected function groupTransitionsBySource(StateMachineVisualizerProcessTransfer $processTransfer): array
    {
        $grouped = [];

        foreach ($processTransfer->getTransitions() as $transition) {
            $from = $this->sanitizeNode($transition->getSourceOrFail());
            $grouped[$from][] = $transition;
        }

        return $grouped;
    }

    /**
     * @param array<\Generated\Shared\Transfer\StateMachineVisualizerTransitionTransfer> $transitions
     *
     * @return array<string, array<\Generated\Shared\Transfer\StateMachineVisualizerTransitionTransfer>>
     */
    protected function groupTransitionsByEvent(array $transitions): array
    {
        $grouped = [];

        foreach ($transitions as $transition) {
            $eventName = $transition->getEvent()?->getName() ?? '';
            $grouped[$eventName][] = $transition;
        }

        return $grouped;
    }

    /**
     * @return array<string>
     */
    public function getHappyPathLineIds(): array
    {
        return $this->happyPathLineIds;
    }

    /**
     * @return array<string>
     */
    public function getDashedLineIds(): array
    {
        return $this->dashedLineIds;
    }

    /**
     * @return array<string>
     */
    public function getElseLineIds(): array
    {
        return $this->elseLineIds;
    }

    /**
     * @param array<\Generated\Shared\Transfer\StateMachineVisualizerTransitionTransfer> $transitions
     */
    protected function appendDuplicateMarkerIfNeeded(string $label, array $transitions): string
    {
        if (count($transitions) <= 1) {
            return $label;
        }

        $firstTarget = $this->sanitizeNode($transitions[0]->getTargetOrFail());
        $firstEvent = $transitions[0]->getEvent()?->getName() ?? '';

        foreach ($transitions as $transition) {
            if ($this->sanitizeNode($transition->getTargetOrFail()) !== $firstTarget) {
                return $label;
            }

            if (($transition->getEvent()?->getName() ?? '') !== $firstEvent) {
                return $label;
            }
        }

        $marker = sprintf('<small style="color:#FF8C00">❗ × %d</small>', count($transitions));

        return $label !== '' ? sprintf('%s<br>%s', $label, $marker) : $marker;
    }

    /**
     * @param array<string> $commands
     */
    protected function buildEventLabel(?StateMachineVisualizerEventTransfer $stateMachineVisualizerEventTransfer, array $commands): string
    {
        if ($stateMachineVisualizerEventTransfer === null) {
            return '';
        }

        $name = $stateMachineVisualizerEventTransfer->getName() ?? '';

        if ($name === '') {
            return '';
        }

        $timeout = $stateMachineVisualizerEventTransfer->getTimeout() !== null ? sprintf('<br>⌛ <span style="font-weight: normal">%s</span>', $stateMachineVisualizerEventTransfer->getTimeout()) : '';
        $timeoutProcessor = $stateMachineVisualizerEventTransfer->getTimeoutProcessor() !== null ? sprintf('<br>⏱ <span style="font-weight: normal">%s</span>', $stateMachineVisualizerEventTransfer->getTimeoutProcessor()) : '';
        $command = $stateMachineVisualizerEventTransfer->getCommand() !== null ? sprintf('<br><span style="font-weight: normal">%s</span>', $stateMachineVisualizerEventTransfer->getCommand()) : '';

        $additionalInformation = '';
        if ($stateMachineVisualizerEventTransfer->getCommand() !== null) {
            $additionalInformation = !isset($commands[$stateMachineVisualizerEventTransfer->getCommand()]) ?
                '<br><small style="color:#FF0000">not implemented</small>' :
                ' ' . $commands[$stateMachineVisualizerEventTransfer->getCommand()];
        }

        $icons = '';
        $icons .= $stateMachineVisualizerEventTransfer->getOnEnter() !== null ? '⬇️' : '';
        $icons .= $stateMachineVisualizerEventTransfer->getManual() !== null ? ' ✋' : '';
        $icons = $icons !== '' ? '<br>' . $icons : '';

        $notDefined = $stateMachineVisualizerEventTransfer->getIsDefined() === false
            ? '<br><small style="color:#FF0000">not defined</small>'
            : '';

        return sprintf('<strong>🔔  %s</strong> %s%s%s%s%s%s', $name, $timeout, $timeoutProcessor, $command, $additionalInformation, $icons, $notDefined);
    }

    /**
     * @param array<string> $conditions
     */
    protected function buildConditionLabel(string $condition, array $conditions): string
    {
        $notImplemented = $condition !== '' && !isset($conditions[$condition])
            ? '<br><small style="color:#FF0000">not implemented</small>'
            : '';

        return sprintf('❓<span style="font-weight:normal">%s</span>%s ', $condition, $notImplemented);
    }

    protected function determineArrow(StateMachineVisualizerTransitionTransfer $stateMachineVisualizerTransitionTransfer, string $label): string
    {
        $isHappy = $stateMachineVisualizerTransitionTransfer->getIsHappy() === true;
        $isDashed = $stateMachineVisualizerTransitionTransfer->getEvent() === null || ($stateMachineVisualizerTransitionTransfer->getEvent()->getName() ?? '') === '';

        if ($isDashed && $isHappy) {
            return $this->createHappyDashedArrow($label);
        }

        if ($isDashed) {
            $id = $this->generateEdgeId();
            $this->dashedLineIds[] = $id;

            return $label !== '' ? sprintf(' %s@-. %s -.-> ', $id, $label) : sprintf(' %s@-. 🔁 -.-> ', $id);
        }

        if ($isHappy) {
            return $this->createHappyArrow($label);
        }

        return $label !== '' ? sprintf(' -- %s --> ', $label) : ' --> ';
    }

    protected function createHappyDashedArrow(string $label): string
    {
        $id = $this->generateEdgeId();
        $this->happyPathLineIds[] = $id;
        $this->dashedLineIds[] = $id;

        if ($label !== '') {
            return sprintf(' %s@-. %s -.-> ', $id, $label);
        }

        return sprintf(' %s@-. 🔁 -.-> ', $id);
    }

    protected function createHappyArrow(string $label): string
    {
        $id = $this->generateEdgeId();
        $this->happyPathLineIds[] = $id;

        if ($label !== '') {
            return sprintf(' %s@-- %s --> ', $id, $label);
        }

        return sprintf(' %s@--> ', $id);
    }

    protected function determinePlainConnector(StateMachineVisualizerTransitionTransfer $transition, string $label = ''): string
    {
        $isHappy = $transition->getIsHappy() === true;
        $isDashed = $transition->getEvent() === null || ($transition->getEvent()->getName() ?? '') === '';

        if ($isDashed || $isHappy) {
            $id = $this->generateEdgeId();

            if ($isDashed) {
                $this->dashedLineIds[] = $id;
            }

            if ($isHappy) {
                $this->happyPathLineIds[] = $id;
            }

            return $label !== '' ? sprintf(' %s@-- %s --- ', $id, $label) : sprintf(' %s@--- ', $id);
        }

        return $label !== '' ? sprintf(' -- %s --- ', $label) : ' --- ';
    }
}

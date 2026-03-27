<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\StateMachineVisualizer\Business\Parser;

use Generated\Shared\Transfer\StateMachineVisualizerEventTransfer;
use Generated\Shared\Transfer\StateMachineVisualizerProcessTransfer;
use Generated\Shared\Transfer\StateMachineVisualizerStateTransfer;
use Generated\Shared\Transfer\StateMachineVisualizerTransitionTransfer;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SimpleXMLElement;

class ProcessXmlParser implements ProcessXmlParserInterface
{
    protected ?string $basePath = null;

    /**
     * @var array<string, string|null>
     */
    protected array $subprocessFileCache = [];

    public function __construct(
        protected VisitedFileTrackerInterface $visitedFileTracker,
    ) {
    }

    /**
     * @inheritDoc
     */
    public function parse(string $processPath): array
    {
        $realPath = realpath($processPath);

        if ($realPath === false) {
            return [];
        }

        $this->basePath = dirname($realPath);
        $this->subprocessFileCache = [];

        $xml = $this->loadXml($realPath);

        if ($xml === null) {
            return [];
        }

        // Seed the cache with all explicit name→file mappings declared in the root XML.
        // This ensures that resolveSubprocessByName always picks the correct file variant
        // (e.g. PaymentRefundNonMarketplace01 instead of PaymentRefund01) when the same
        // logical subprocess name is shared by multiple file variants.
        $this->buildSubprocessFileCache($realPath, $xml);

        // Phase 1: collect all events from all files
        $eventMap = [];
        $eventVisited = [];
        $this->collectEvents($realPath, $eventMap, $eventVisited);

        // Phase 2: parse processes using the complete event map
        $this->visitedFileTracker->reset();

        return $this->deduplicateSubprocessStates($this->parseProcesses($realPath, $eventMap));
    }

    /**
     * @param array<string, \Generated\Shared\Transfer\StateMachineVisualizerEventTransfer> $eventMap
     * @param array<string, bool> $visited
     *
     * @return void
     */
    protected function collectEvents(string $processPath, array &$eventMap, array &$visited): void
    {
        $processName = pathinfo($processPath, PATHINFO_FILENAME);

        if (isset($visited[$processName])) {
            return;
        }

        $xml = $this->loadXml($processPath);

        if ($xml === null) {
            return;
        }

        $visited[$processName] = true;

        foreach ($xml->process as $process) {
            if (isset($process->events)) {
                foreach ($process->events->event as $event) {
                    $name = (string)$event['name'];

                    if (!isset($eventMap[$name])) {
                        $eventMap[$name] = $this->createEventTransfer($event);

                        continue;
                    }

                    $this->mergeEventAttributes($eventMap[$name], $event);
                }
            }

            $file = (string)($process['file'] ?? '');

            if ($file !== '') {
                $subPath = $this->resolveSubprocessPath($processPath, $file);

                if ($subPath !== null) {
                    $this->collectEvents($subPath, $eventMap, $visited);
                }
            }

            if (!isset($process->subprocesses)) {
                continue;
            }

            foreach ($process->subprocesses->process as $subprocessName) {
                $subPath = $this->resolveSubprocessByName((string)$subprocessName);

                if ($subPath === null) {
                    continue;
                }

                $this->collectEvents($subPath, $eventMap, $visited);
            }
        }
    }

    /**
     * @param array<string, \Generated\Shared\Transfer\StateMachineVisualizerEventTransfer> $eventMap
     *
     * @return array<\Generated\Shared\Transfer\StateMachineVisualizerProcessTransfer>
     */
    protected function parseProcesses(string $processPath, array $eventMap): array
    {
        $processName = pathinfo($processPath, PATHINFO_FILENAME);

        if ($this->visitedFileTracker->haveVisited($processName)) {
            return [];
        }

        $xml = $this->loadXml($processPath);

        if ($xml === null) {
            return [];
        }

        $this->visitedFileTracker->markAsVisited($processName);

        $processTransfers = [];

        foreach ($xml->process as $process) {
            $states = $this->parseStates($process);

            if (count($states) > 0) {
                $name = (string)($process['name'] ?? pathinfo($processPath, PATHINFO_FILENAME));
                $transitions = $this->parseTransitions($process, $eventMap);

                $stateMachineVisualizerProcessTransfer = (new StateMachineVisualizerProcessTransfer())
                    ->setName($name);

                foreach ($states as $state) {
                    $stateMachineVisualizerProcessTransfer->addState($state);
                }

                foreach ($transitions as $transition) {
                    $stateMachineVisualizerProcessTransfer->addTransition($transition);
                }

                $processTransfers[] = $stateMachineVisualizerProcessTransfer;
            }

            $file = (string)($process['file'] ?? '');

            if ($file !== '') {
                $subPath = $this->resolveSubprocessPath($processPath, $file);

                if ($subPath !== null) {
                    $subProcesses = $this->parseProcesses($subPath, $eventMap);
                    $processTransfers = array_merge($processTransfers, $subProcesses);
                }
            }

            if (!isset($process->subprocesses)) {
                continue;
            }

            foreach ($process->subprocesses->process as $subprocessName) {
                $subPath = $this->resolveSubprocessByName((string)$subprocessName);

                if ($subPath === null) {
                    continue;
                }

                $subProcesses = $this->parseProcesses($subPath, $eventMap);
                $processTransfers = array_merge($processTransfers, $subProcesses);
            }
        }

        return $processTransfers;
    }

    /**
     * @return array<\Generated\Shared\Transfer\StateMachineVisualizerStateTransfer>
     */
    protected function parseStates(SimpleXMLElement $process): array
    {
        if (!isset($process->states)) {
            return [];
        }

        $states = [];

        foreach ($process->states->state as $state) {
            $stateMachineVisualizerStateTransfer = (new StateMachineVisualizerStateTransfer())
                ->setName((string)$state['name'])
                ->setIsReserved(isset($state['reserved']));

            if (isset($state['display'])) {
                $stateMachineVisualizerStateTransfer->setDisplay((string)$state['display']);
            }

            if (isset($state->flag)) {
                foreach ($state->flag as $flag) {
                    $stateMachineVisualizerStateTransfer->addFlag((string)$flag);
                }
            }

            $states[] = $stateMachineVisualizerStateTransfer;
        }

        return $states;
    }

    /**
     * @param array<string, \Generated\Shared\Transfer\StateMachineVisualizerEventTransfer> $eventMap
     *
     * @return array<\Generated\Shared\Transfer\StateMachineVisualizerTransitionTransfer>
     */
    protected function parseTransitions(SimpleXMLElement $process, array $eventMap): array
    {
        if (!isset($process->transitions)) {
            return [];
        }

        $transitions = [];

        foreach ($process->transitions->transition as $transition) {
            $eventName = (string)$transition->event;
            $stateMachineVisualizerEventTransfer = $eventMap[$eventName] ?? null;

            if ($eventName !== '' && $stateMachineVisualizerEventTransfer === null) {
                $stateMachineVisualizerEventTransfer = (new StateMachineVisualizerEventTransfer())
                    ->setName($eventName)
                    ->setIsDefined(false);
            }

            $transitions[] = (new StateMachineVisualizerTransitionTransfer())
                ->setSource((string)$transition->source)
                ->setTarget((string)$transition->target)
                ->setEvent($stateMachineVisualizerEventTransfer)
                ->setCondition((string)($transition['condition'] ?? ''))
                ->setIsHappy(isset($transition['happy']));
        }

        return $transitions;
    }

    protected function createEventTransfer(SimpleXMLElement $event): StateMachineVisualizerEventTransfer
    {
        $stateMachineVisualizerEventTransfer = (new StateMachineVisualizerEventTransfer())
            ->setName((string)$event['name'])
            ->setIsDefined(true);

        if (isset($event['timeout'])) {
            $stateMachineVisualizerEventTransfer->setTimeout((string)$event['timeout']);
        }

        if (isset($event['command'])) {
            $stateMachineVisualizerEventTransfer->setCommand((string)$event['command']);
        }

        if (isset($event['onEnter'])) {
            $stateMachineVisualizerEventTransfer->setOnEnter((string)$event['onEnter']);
        }

        if (isset($event['manual'])) {
            $stateMachineVisualizerEventTransfer->setManual((string)$event['manual']);
        }

        if (isset($event['timeoutProcessor'])) {
            $stateMachineVisualizerEventTransfer->setTimeoutProcessor((string)$event['timeoutProcessor']);
        }

        return $stateMachineVisualizerEventTransfer;
    }

    protected function mergeEventAttributes(StateMachineVisualizerEventTransfer $existing, SimpleXMLElement $event): void
    {
        if ($existing->getCommand() === null && isset($event['command'])) {
            $existing->setCommand((string)$event['command']);
        }

        if ($existing->getTimeout() === null && isset($event['timeout'])) {
            $existing->setTimeout((string)$event['timeout']);
        }

        if ($existing->getOnEnter() === null && isset($event['onEnter'])) {
            $existing->setOnEnter((string)$event['onEnter']);
        }

        if ($existing->getManual() === null && isset($event['manual'])) {
            $existing->setManual((string)$event['manual']);
        }

        if ($existing->getTimeoutProcessor() === null && isset($event['timeoutProcessor'])) {
            $existing->setTimeoutProcessor((string)$event['timeoutProcessor']);
        }
    }

    /**
     * @param array<\Generated\Shared\Transfer\StateMachineVisualizerProcessTransfer> $processTransfers
     *
     * @return array<\Generated\Shared\Transfer\StateMachineVisualizerProcessTransfer>
     */
    protected function deduplicateSubprocessStates(array $processTransfers): array
    {
        if (count($processTransfers) <= 1) {
            return $processTransfers;
        }

        $subprocessStateNames = [];

        foreach (array_slice($processTransfers, 1) as $subProcess) {
            foreach ($subProcess->getStates() as $state) {
                $subprocessStateNames[$state->getNameOrFail()] = true;
            }
        }

        $mainProcess = $processTransfers[0];
        $filteredMainProcess = (new StateMachineVisualizerProcessTransfer())
            ->setName($mainProcess->getNameOrFail());

        foreach ($mainProcess->getStates() as $state) {
            if (isset($subprocessStateNames[$state->getNameOrFail()])) {
                continue;
            }

            $filteredMainProcess->addState($state);
        }

        foreach ($mainProcess->getTransitions() as $transition) {
            $filteredMainProcess->addTransition($transition);
        }

        $processTransfers[0] = $filteredMainProcess;

        return $processTransfers;
    }

    protected function buildSubprocessFileCache(string $rootXmlPath, SimpleXMLElement $xml): void
    {
        foreach ($xml->process as $process) {
            $name = (string)($process['name'] ?? '');
            $file = (string)($process['file'] ?? '');

            if ($name === '' || $file === '') {
                continue;
            }

            $resolvedPath = $this->resolveSubprocessPath($rootXmlPath, $file);

            if ($resolvedPath === null) {
                continue;
            }

            $this->subprocessFileCache[$name] = $resolvedPath;
        }
    }

    protected function resolveSubprocessByName(string $processName): ?string
    {
        if ($this->basePath === null) {
            return null;
        }

        if (array_key_exists($processName, $this->subprocessFileCache)) {
            return $this->subprocessFileCache[$processName];
        }

        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($this->basePath, RecursiveDirectoryIterator::SKIP_DOTS),
        );

        foreach ($iterator as $file) {
            if ($file->getExtension() !== 'xml') {
                continue;
            }

            $filename = $file->getBasename('.xml');

            // Match process name followed by optional numeric suffix, e.g. "CreateGiftCard" matches "CreateGiftCard01"
            if (!preg_match('/^' . preg_quote($processName, '/') . '\d*$/', $filename)) {
                continue;
            }

            $realPath = $file->getRealPath();
            $this->subprocessFileCache[$processName] = $realPath;

            return $realPath;
        }

        $this->subprocessFileCache[$processName] = null;

        return null;
    }

    protected function resolveSubprocessPath(string $parentPath, string $subFile): ?string
    {
        $candidatePath = dirname($parentPath) . '/' . $subFile;
        $realPath = realpath($candidatePath);

        if ($realPath === false) {
            return null;
        }

        if ($this->basePath !== null && !str_starts_with($realPath, $this->basePath)) {
            return null;
        }

        return $realPath;
    }

    protected function loadXml(string $path): ?SimpleXMLElement
    {
        $previousErrorReporting = libxml_use_internal_errors(true);
        $xml = simplexml_load_file($path);
        libxml_clear_errors();
        libxml_use_internal_errors($previousErrorReporting);

        if ($xml === false) {
            return null;
        }

        return $xml;
    }
}

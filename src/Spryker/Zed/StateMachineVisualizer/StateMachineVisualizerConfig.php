<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\StateMachineVisualizer;

use Generated\Shared\Transfer\StateMachineVisualizerElementStyleTransfer;
use Generated\Shared\Transfer\StateMachineVisualizerStyleTransfer;
use Spryker\Zed\Kernel\AbstractBundleConfig;

class StateMachineVisualizerConfig extends AbstractBundleConfig
{
    /**
     * Specification:
     * - Returns default visual style configuration used by the state machine visualizer renderer.
     * - Values are read from configuration constants and fall back to sensible defaults.
     * - The returned transfer describes styles for subgraphs, initial/normal/final/failed/obsolete states
     *   and the happy path transition style.
     *
     * @api
     */
    public function getDefaultStyleConfig(): StateMachineVisualizerStyleTransfer
    {
        return (new StateMachineVisualizerStyleTransfer())
            ->setSubGraphStyle(
                (new StateMachineVisualizerElementStyleTransfer())
                    ->setBackgroundColor('#F8F9FA')
                    ->setBorderColor('#DEE2E6')
                    ->setBorderWidth('2'),
            )
            ->setInitialStateStyle(
                (new StateMachineVisualizerElementStyleTransfer())
                    ->setBackgroundColor('#D5F5E3')
                    ->setBorderColor('#27AE60')
                    ->setBorderWidth('2')
                    ->setFontColor('#2C3E50'),
            )
            ->setNormalStateStyle(
                (new StateMachineVisualizerElementStyleTransfer())
                    ->setBackgroundColor('#FFFADD')
                    ->setBorderColor('#33CC66')
                    ->setBorderWidth('2')
                    ->setFontColor('#FFFFFF'),
            )
            ->setFinalStateStyle(
                (new StateMachineVisualizerElementStyleTransfer())
                    ->setBackgroundColor('#D6EAF8')
                    ->setBorderColor('#2980B9')
                    ->setBorderWidth('3\2')
                    ->setFontColor('#2C3E50'),
            )
            ->setFailedStateStyle(
                (new StateMachineVisualizerElementStyleTransfer())
                    ->setBackgroundColor('#FADBD8')
                    ->setBorderColor('#C0392B')
                    ->setBorderWidth('2')
                    ->setFontColor('#2C3E50'),
            )
            ->setObsoleteStateStyle(
                (new StateMachineVisualizerElementStyleTransfer())
                    ->setBackgroundColor('#FFFADD')
                    ->setBorderColor('#7F8C8D')
                    ->setBorderWidth('2')
                    ->setFontColor('#ECF0F1'),
            )
            ->setUnreachableStateStyle(
                (new StateMachineVisualizerElementStyleTransfer())
                    ->setBackgroundColor('#FFFADD')
                    ->setBorderColor('#FF0000')
                    ->setBorderWidth('2')
                    ->setFontColor('#FFFFFF'),
            )
            ->setHappyPathStyle(
                (new StateMachineVisualizerElementStyleTransfer())
                    ->setColor('#2ECC71'),
            );
    }

    /**
     * Specification:
     * - Returns a JSON encoded Mermaid global configuration string consumed by the frontend renderer.
     * - Falls back to a set of defaults that enable HTML labels and an ELK layout for rendering.
     *
     * @api
     *
     * @return string JSON encoded configuration for Mermaid
     */
    public function getMermaidGlobalConfiguration(): string
    {
        $defaultMermaidConfig = [
            'htmlLabels' => true,
            'useMaxWidth' => true,
            'startOnLoad' => false,
            'logLevel' => 0,
            'layout' => 'elk',
            'elk' => [
                // Preserve the order states and transitions are declared in the model
                'layered.considerModelOrder.strategy' => 'NODES_AND_EDGES',
                // Break cycles by reversing edges that go against declaration order, keeping `new` at top
                'layered.cycleBreaking.strategy' => 'MODEL_ORDER',
                // Include cross-subgraph edges in compound layout so subprocess blocks stay below the main block
                'hierarchyHandling' => 'INCLUDE_CHILDREN',
                // Reduce vertical distance between layers to shorten edges
                'layered.spacing.nodeNodeBetweenLayers' => 40,
                // Reduce horizontal spacing between nodes in the same layer
                'spacing.nodeNode' => 20,
                // Reduce spacing between edges and nodes
                'layered.spacing.edgeNodeBetweenLayers' => 20,
                // Use spline routing so edges curve naturally and connect at the nearest side of each node
                'edgeRouting' => 'SPLINES',
                // Allow ELK to connect edges at any side of a node, not just top (in) / bottom (out)
                'portConstraints' => 'FREE',
                // Use Network Simplex node placement to minimise edge crossings and total edge length
                'nodePlacement.strategy' => 'NETWORK_SIMPLEX',
                // Minimise edge crossings between layers using layer sweep heuristic
                'layered.crossingMinimization.strategy' => 'LAYER_SWEEP',
                // Treat all nodes as one connected unit so ELK can globally optimise block placement
                'separateConnectedComponents' => false,
                // After placement, compact nodes to reduce total edge length
                'layered.compaction.postCompaction.strategy' => 'EDGE_LENGTH',
            ],
            'look' => 'default',
            'theme' => 'base',
            'themeVariables' => [
                'edgeLabelBackground' => '#FFFFFF',
            ],
        ];

        return (string)json_encode($defaultMermaidConfig);
    }
}

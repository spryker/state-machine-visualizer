<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\StateMachineVisualizer\Business;

use Spryker\Service\UtilSanitizeXss\UtilSanitizeXssServiceInterface;
use Spryker\Zed\Kernel\Business\AbstractBusinessFactory;
use Spryker\Zed\StateMachineVisualizer\Business\Builder\ProcessViewDataBuilder;
use Spryker\Zed\StateMachineVisualizer\Business\Builder\ProcessViewDataBuilderInterface;
use Spryker\Zed\StateMachineVisualizer\Business\Parser\ProcessXmlParser;
use Spryker\Zed\StateMachineVisualizer\Business\Parser\ProcessXmlParserInterface;
use Spryker\Zed\StateMachineVisualizer\Business\Parser\VisitedFileTracker;
use Spryker\Zed\StateMachineVisualizer\Business\Parser\VisitedFileTrackerInterface;
use Spryker\Zed\StateMachineVisualizer\Business\Renderer\Mermaid\MermaidRenderer;
use Spryker\Zed\StateMachineVisualizer\Business\Renderer\Mermaid\MermaidStateProcessor;
use Spryker\Zed\StateMachineVisualizer\Business\Renderer\Mermaid\MermaidStyleMapper;
use Spryker\Zed\StateMachineVisualizer\Business\Renderer\Mermaid\MermaidTransitionProcessor;
use Spryker\Zed\StateMachineVisualizer\Business\Renderer\RendererInterface;
use Spryker\Zed\StateMachineVisualizer\Business\Renderer\StyleMapperInterface;
use Spryker\Zed\StateMachineVisualizer\StateMachineVisualizerDependencyProvider;

/**
 * @method \Spryker\Zed\StateMachineVisualizer\StateMachineVisualizerConfig getConfig()
 */
class StateMachineVisualizerBusinessFactory extends AbstractBusinessFactory
{
    public function createProcessViewDataBuilder(): ProcessViewDataBuilderInterface
    {
        return new ProcessViewDataBuilder(
            $this->createProcessXmlParser(),
            $this->createMermaidRenderer(),
            $this->getUtilSanitizeXssService(),
        );
    }

    public function createProcessXmlParser(): ProcessXmlParserInterface
    {
        return new ProcessXmlParser(
            $this->createVisitedFileTracker(),
        );
    }

    public function createVisitedFileTracker(): VisitedFileTrackerInterface
    {
        return new VisitedFileTracker();
    }

    public function createMermaidRenderer(): RendererInterface
    {
        return new MermaidRenderer(
            $this->createMermaidStateProcessor(),
            $this->createMermaidTransitionProcessor(),
            $this->createMermaidStyleMapper(),
            $this->getConfig(),
        );
    }

    public function createMermaidStateProcessor(): MermaidStateProcessor
    {
        return new MermaidStateProcessor(
            $this->createMermaidStyleMapper(),
            $this->getConfig(),
        );
    }

    public function createMermaidTransitionProcessor(): MermaidTransitionProcessor
    {
        return new MermaidTransitionProcessor();
    }

    public function createMermaidStyleMapper(): StyleMapperInterface
    {
        return new MermaidStyleMapper(
            $this->getConfig(),
        );
    }

    public function getUtilSanitizeXssService(): UtilSanitizeXssServiceInterface
    {
        return $this->getProvidedDependency(StateMachineVisualizerDependencyProvider::SERVICE_UTIL_SANITIZE_XSS);
    }
}

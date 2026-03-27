<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\StateMachineVisualizer\Business\Builder;

use Generated\Shared\Transfer\StateMachineVisualizerRequestTransfer;
use Spryker\Service\UtilSanitizeXss\UtilSanitizeXssServiceInterface;
use Spryker\Zed\StateMachineVisualizer\Business\Parser\ProcessXmlParserInterface;
use Spryker\Zed\StateMachineVisualizer\Business\Renderer\RendererContext;
use Spryker\Zed\StateMachineVisualizer\Business\Renderer\RendererInterface;

class ProcessViewDataBuilder implements ProcessViewDataBuilderInterface
{
    public function __construct(
        protected ProcessXmlParserInterface $processXmlParser,
        protected RendererInterface $renderer,
        protected UtilSanitizeXssServiceInterface $sanitizeXssService,
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function buildViewData(StateMachineVisualizerRequestTransfer $stateMachineVisualizerRequestTransfer): array
    {
        $processTransfers = $this->processXmlParser->parse($stateMachineVisualizerRequestTransfer->getProcessPathOrFail());
        $viewData = $this->renderer->render($processTransfers, new RendererContext(), $stateMachineVisualizerRequestTransfer->getConditions(), $stateMachineVisualizerRequestTransfer->getCommands());
        $viewData['state'] = $this->sanitizeXssService->sanitizeXss($stateMachineVisualizerRequestTransfer->getHighlightedState() ?? '');
        $viewData['alternativeUrls'] = $stateMachineVisualizerRequestTransfer->getAlternativeUrls();

        return $viewData;
    }
}

<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\StateMachineVisualizer\Business\Renderer\Mermaid;

use Generated\Shared\Transfer\StateMachineVisualizerElementStyleTransfer;
use Generated\Shared\Transfer\StateMachineVisualizerStyleTransfer;
use Spryker\Zed\StateMachineVisualizer\Business\Renderer\StyleMapperInterface;
use Spryker\Zed\StateMachineVisualizer\StateMachineVisualizerConfig;

class MermaidStyleMapper implements StyleMapperInterface
{
    public function __construct(
        protected StateMachineVisualizerConfig $config,
    ) {
    }

    public function mapStyle(string $elementName, string $elementType): string
    {
        $defaultStyle = $this->config->getDefaultStyleConfig();
        $style = $this->resolveStyleByType($defaultStyle, $elementType);

        if ($style === null) {
            return '';
        }

        return sprintf(
            'style %s fill:%s,stroke:%s,stroke-width:%spx,color:%s',
            $elementName,
            $style->getBackgroundColor(),
            $style->getBorderColor(),
            $style->getBorderWidth(),
            $style->getFontColor(),
        );
    }

    protected function resolveStyleByType(
        StateMachineVisualizerStyleTransfer $styleConfig,
        string $elementType,
    ): ?StateMachineVisualizerElementStyleTransfer {
        return match ($elementType) {
            'initial' => $styleConfig->getInitialStateStyle(),
            'normal' => $styleConfig->getNormalStateStyle(),
            'final' => $styleConfig->getFinalStateStyle(),
            'failed' => $styleConfig->getFailedStateStyle(),
            'obsolete' => $styleConfig->getObsoleteStateStyle(),
            'unreachable' => $styleConfig->getUnreachableStateStyle(),
            default => null,
        };
    }
}

<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\StateMachineVisualizer\Business\Renderer;

interface StyleMapperInterface
{
    /**
     * @param string $elementName The name of the element (e.g., state name).
     * @param string $elementType The classification of the element (e.g., 'initial', 'final', 'failed', 'obsolete').
     *
     * @return string Renderer-specific style definition.
     */
    public function mapStyle(string $elementName, string $elementType): string;
}

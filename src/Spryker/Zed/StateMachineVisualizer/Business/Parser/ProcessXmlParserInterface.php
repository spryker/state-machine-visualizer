<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\StateMachineVisualizer\Business\Parser;

interface ProcessXmlParserInterface
{
    /**
     * @param string $processPath Absolute path to the root process XML file.
     *
     * @return array<\Generated\Shared\Transfer\StateMachineVisualizerProcessTransfer>
     */
    public function parse(string $processPath): array;
}

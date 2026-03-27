<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace SprykerTest\Zed\StateMachineVisualizer;

use Codeception\Actor;
use Generated\Shared\DataBuilder\StateMachineVisualizerStyleBuilder;
use Generated\Shared\Transfer\StateMachineVisualizerStyleTransfer;

/**
 * Inherited Methods
 *
 * @method void wantTo($text)
 * @method void wantToTest($text)
 * @method void execute($callable)
 * @method void expectTo($prediction)
 * @method void expect($prediction)
 * @method void amGoingTo($argumentation)
 * @method void am($role)
 * @method void lookForwardTo($achieveValue)
 * @method void comment($description)
 * @method void pause($vars = [])
 *
 * @SuppressWarnings(PHPMD)
 */
class StateMachineVisualizerBusinessTester extends Actor
{
    use _generated\StateMachineVisualizerBusinessTesterActions;

    public function generateStateMachineVisualizerStyleTransfer(array $seed = []): StateMachineVisualizerStyleTransfer
    {
        return (new StateMachineVisualizerStyleBuilder($seed))->build();
    }

    public function cleanUpDynamicData(string $text): string
    {
        // change dynamic hash to static value for test assertion
        $text = preg_replace('/\bclass [0-9a-f]{8}\b/', 'class XXX', $text);
        $text = preg_replace('/\b[0-9a-f]{8}@/', 'XXX@', $text);
        // Normalize line endings and trim whitespace for consistent assertions
        $text = str_replace(["\r\n", "\r"], "\n", trim($text));
        $text = preg_replace('/^\s*$/m', '', $text);

        return $text;
    }
}

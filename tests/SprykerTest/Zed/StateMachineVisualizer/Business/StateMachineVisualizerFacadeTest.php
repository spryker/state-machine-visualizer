<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace SprykerTest\Zed\StateMachineVisualizer\Business;

use Codeception\Test\Unit;
use Generated\Shared\Transfer\StateMachineVisualizerRequestTransfer;
use Spryker\Service\UtilSanitizeXss\UtilSanitizeXssServiceInterface;
use Spryker\Zed\StateMachineVisualizer\StateMachineVisualizerDependencyProvider;
use SprykerTest\Zed\StateMachineVisualizer\StateMachineVisualizerBusinessTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group StateMachineVisualizer
 * @group Business
 * @group Facade
 * @group StateMachineVisualizerFacadeTest
 * Add your own group annotations below this line
 */
class StateMachineVisualizerFacadeTest extends Unit
{
    protected StateMachineVisualizerBusinessTester $tester;

    public function testBuildViewDataReturnsMermaidFlowChartForGivenProcessPath(): void
    {
        $sanitizeMock = $this->createMock(UtilSanitizeXssServiceInterface::class);
        $sanitizeMock->method('sanitizeXss')->willReturnArgument(0);

        $this->tester->setDependency(StateMachineVisualizerDependencyProvider::SERVICE_UTIL_SANITIZE_XSS, $sanitizeMock);

        $request = (new StateMachineVisualizerRequestTransfer())
            ->setProcessPath(__DIR__ . '/../_support/data/oms/TestProcess.xml');

        $viewData = $this->tester->getFacade()->buildViewData($request);

        $this->assertArrayHasKey('flowChart', $viewData);
        $this->assertArrayHasKey('config', $viewData);
        $this->assertArrayHasKey('defaultStyles', $viewData);
        $this->assertArrayHasKey('state', $viewData);
        $this->assertArrayHasKey('alternativeUrls', $viewData);
        $this->assertNotEmpty($viewData['flowChart']);

        $expectedFlowChart = file_get_contents(__DIR__ . '/../_support/data/expectedFlowChart.txt');
        $this->assertSame($this->tester->cleanUpDynamicData($expectedFlowChart), $this->tester->cleanUpDynamicData($viewData['flowChart']));
    }
}

<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\StateMachineVisualizer\Communication;

use Spryker\Zed\Kernel\Communication\AbstractCommunicationFactory;
use Spryker\Zed\Kernel\Communication\BusinessFactoryResolverAwareTrait;
use Spryker\Zed\Oms\Business\OmsFacadeInterface;
use Spryker\Zed\StateMachine\Business\StateMachineFacadeInterface;
use Spryker\Zed\StateMachineVisualizer\Business\Builder\ProcessViewDataBuilderInterface;
use Spryker\Zed\StateMachineVisualizer\Communication\Builder\ProcessVisualizerRequestBuilder;
use Spryker\Zed\StateMachineVisualizer\Communication\Builder\ProcessVisualizerRequestBuilderInterface;
use Spryker\Zed\StateMachineVisualizer\StateMachineVisualizerDependencyProvider;

/**
 * @method \Spryker\Zed\StateMachineVisualizer\StateMachineVisualizerConfig getConfig()
 * @method \Spryker\Zed\StateMachineVisualizer\Business\StateMachineVisualizerBusinessFactory getBusinessFactory()
 */
class StateMachineVisualizerCommunicationFactory extends AbstractCommunicationFactory
{
    use BusinessFactoryResolverAwareTrait;

    public function createProcessViewDataBuilder(): ProcessViewDataBuilderInterface
    {
        return $this->getBusinessFactory()->createProcessViewDataBuilder();
    }

    public function createProcessVisualizerRequestBuilder(): ProcessVisualizerRequestBuilderInterface
    {
        return new ProcessVisualizerRequestBuilder(
            $this->getOmsFacade(),
            $this->getStateMachineFacade(),
        );
    }

    public function getOmsFacade(): OmsFacadeInterface
    {
        return $this->getProvidedDependency(StateMachineVisualizerDependencyProvider::FACADE_OMS);
    }

    public function getStateMachineFacade(): StateMachineFacadeInterface
    {
        return $this->getProvidedDependency(StateMachineVisualizerDependencyProvider::FACADE_STATE_MACHINE);
    }
}

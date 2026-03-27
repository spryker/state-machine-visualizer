<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\StateMachineVisualizer\Business\Renderer;

class RendererContext implements RendererContextInterface
{
    /**
     * @var array<string>
     */
    protected array $states = [];

    /**
     * @var array<string>
     */
    protected array $transitionStates = [];

    /**
     * @var array<string>
     */
    protected array $nonFinalStates = [];

    /**
     * @var array<string>
     */
    protected array $unreachableStates = [];

    public function addState(string $state): void
    {
        $this->states[$state] = $state;
    }

    public function addTransitionState(string $state): void
    {
        $this->transitionStates[$state] = $state;
    }

    public function addNonFinalState(string $state): void
    {
        $this->nonFinalStates[$state] = $state;
    }

    public function addUnreachableState(string $state): void
    {
        $this->unreachableStates[$state] = $state;
    }

    public function isUnreachable(string $state): bool
    {
        return isset($this->unreachableStates[$state]);
    }

    /**
     * {@inheritDoc}
     */
    public function getStates(): array
    {
        return $this->states;
    }

    /**
     * {@inheritDoc}
     */
    public function getTransitionStates(): array
    {
        return $this->transitionStates;
    }

    /**
     * {@inheritDoc}
     */
    public function getNonFinalStates(): array
    {
        return $this->nonFinalStates;
    }

    /**
     * {@inheritDoc}
     */
    public function getUnreachableStates(): array
    {
        return $this->unreachableStates;
    }
}

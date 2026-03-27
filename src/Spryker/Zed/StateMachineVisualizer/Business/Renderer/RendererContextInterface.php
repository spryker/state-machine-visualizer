<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\StateMachineVisualizer\Business\Renderer;

interface RendererContextInterface
{
    public function addState(string $state): void;

    public function addTransitionState(string $state): void;

    public function addNonFinalState(string $state): void;

    public function addUnreachableState(string $state): void;

    public function isUnreachable(string $state): bool;

    /**
     * @return array<string>
     */
    public function getStates(): array;

    /**
     * @return array<string>
     */
    public function getTransitionStates(): array;

    /**
     * @return array<string>
     */
    public function getNonFinalStates(): array;

    /**
     * @return array<string>
     */
    public function getUnreachableStates(): array;
}

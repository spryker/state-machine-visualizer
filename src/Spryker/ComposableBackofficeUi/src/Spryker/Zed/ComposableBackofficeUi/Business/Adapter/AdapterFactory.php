<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\ComposableBackofficeUi\Business\Adapter;

/**
 * Factory for UI framework adapters.
 * Allows different UI frameworks (FalconUI, EasyAdmin, etc.) to be used.
 *
 * Adapters are registered via DependencyProvider from project level or other modules.
 */
class AdapterFactory
{
    protected const DEFAULT_ADAPTER = 'falcon-ui';

    /**
     * @var array<string, \Spryker\Zed\ComposableBackofficeUi\Business\Adapter\AdapterInterface>
     */
    protected array $adapters = [];

    /**
     * @param iterable<\Spryker\Zed\ComposableBackofficeUi\Business\Adapter\AdapterInterface> $adapters Adapters provided via Symfony DI tagged services
     */
    public function __construct(iterable $adapters = [])
    {
        foreach ($adapters as $adapter) {
            $this->adapters[$adapter->getName()] = $adapter;
        }
    }

    public function getAdapter(string $name): AdapterInterface
    {
        return $this->adapters[$name] ?? $this->getDefaultAdapter();
    }

    public function getDefaultAdapter(): AdapterInterface
    {
        return $this->adapters[static::DEFAULT_ADAPTER];
    }

    /**
     * @return array<string>
     */
    public function getAvailableAdapterNames(): array
    {
        return array_keys($this->adapters);
    }
}

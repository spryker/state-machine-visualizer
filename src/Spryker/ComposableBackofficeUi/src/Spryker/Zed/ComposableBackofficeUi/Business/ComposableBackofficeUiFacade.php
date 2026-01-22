<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\ComposableBackofficeUi\Business;

use Spryker\Zed\ComposableBackofficeUi\Business\Adapter\AdapterFactory;
use Spryker\Zed\Kernel\Business\AbstractFacade;

class ComposableBackofficeUiFacade extends AbstractFacade implements ComposableBackofficeUiFacadeInterface
{
    /**
     * {@inheritDoc}
     *
     * @api
     *
     * @param array<string, mixed> $config
     *
     * @return array<string, mixed>
     */
    public function mapEntityConfig(array $config): array
    {
        /** @var \Spryker\Zed\ComposableBackofficeUi\Business\Adapter\AdapterFactory $adapterFactory */
        $adapterFactory = $this->getService(AdapterFactory::class);

        return $adapterFactory->getDefaultAdapter()->adapt($config);
    }
}

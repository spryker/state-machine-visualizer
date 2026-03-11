<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Spryker Marketplace License Agreement. See LICENSE file.
 */

namespace SprykerShop\Yves\MerchantWidget;

use Spryker\Yves\Kernel\AbstractFactory;
use SprykerShop\Yves\MerchantWidget\Dependency\Client\MerchantWidgetToMerchantStorageClientInterface;
use SprykerShop\Yves\MerchantWidget\Reader\MerchantReader;
use SprykerShop\Yves\MerchantWidget\Reader\MerchantReaderInterface;

class MerchantWidgetFactory extends AbstractFactory
{
    public function getMerchantStorageClient(): MerchantWidgetToMerchantStorageClientInterface
    {
        return $this->getProvidedDependency(MerchantWidgetDependencyProvider::CLIENT_MERCHANT_STORAGE);
    }

    public function createMerchantReader(): MerchantReaderInterface
    {
        return new MerchantReader($this->getMerchantStorageClient());
    }
}

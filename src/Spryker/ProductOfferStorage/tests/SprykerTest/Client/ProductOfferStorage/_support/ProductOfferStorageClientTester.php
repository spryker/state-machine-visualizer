<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Spryker Marketplace License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace SprykerTest\Client\ProductOfferStorage;

use Codeception\Actor;
use Spryker\Client\ProductOfferStorage\Dependency\Client\ProductOfferStorageToStorageClientInterface;
use Spryker\Client\ProductOfferStorage\ProductOfferStorageDependencyProvider;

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
 *
 * @method \Spryker\Client\ProductOfferStorage\ProductOfferStorageClientInterface getClient()
 */
class ProductOfferStorageClientTester extends Actor
{
    use _generated\ProductOfferStorageClientTesterActions;

    /**
     * @var string
     */
    public const PRODUCT_CONCRETE_SKU_1 = 'concrete-sku-1';

    /**
     * @var string
     */
    public const PRODUCT_CONCRETE_SKU_2 = 'concrete-sku-2';

    /**
     * @var string
     */
    public const PRODUCT_OFFER_REFERENCE_1 = 'offer-ref-1';

    /**
     * @var string
     */
    public const PRODUCT_OFFER_REFERENCE_2 = 'offer-ref-2';

    /**
     * @var string
     */
    public const PRODUCT_OFFER_REFERENCE_3 = 'offer-ref-3';

    /**
     * @var string
     */
    public const MERCHANT_REFERENCE_1 = 'merchant-1';

    /**
     * @param \Spryker\Client\ProductOfferStorage\Dependency\Client\ProductOfferStorageToStorageClientInterface $storageClientMock
     *
     * @return void
     */
    public function setStorageClientMock(ProductOfferStorageToStorageClientInterface $storageClientMock): void
    {
        $this->setDependency(ProductOfferStorageDependencyProvider::CLIENT_STORAGE, $storageClientMock);
    }

    /**
     * @param array<\Spryker\Client\ProductOfferStorageExtension\Dependency\Plugin\ProductOfferStorageExpanderPluginInterface> $plugins
     *
     * @return void
     */
    public function setProductOfferStorageExpanderPlugins(array $plugins): void
    {
        $this->setDependency(ProductOfferStorageDependencyProvider::PLUGINS_PRODUCT_OFFER_STORAGE_EXPANDER, $plugins);
    }

    /**
     * @param array<\Spryker\Client\ProductOfferStorageExtension\Dependency\Plugin\ProductOfferStorageFilterPluginInterface> $plugins
     *
     * @return void
     */
    public function setProductOfferStorageFilterPlugins(array $plugins): void
    {
        $this->setDependency(ProductOfferStorageDependencyProvider::PLUGINS_PRODUCT_OFFER_STORAGE_FILTER, $plugins);
    }

    /**
     * @param \Spryker\Client\ProductOfferStorageExtension\Dependency\Plugin\ProductOfferStorageCollectionSorterPluginInterface $plugin
     *
     * @return void
     */
    public function setProductOfferStorageCollectionSorterPlugin($plugin): void
    {
        $this->setDependency(ProductOfferStorageDependencyProvider::PLUGIN_PRODUCT_OFFER_STORAGE_COLLECTION_SORTER, $plugin);
    }
}

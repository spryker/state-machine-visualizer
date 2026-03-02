<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Glue\ProductConfigurationsPriceProductVolumesRestApi;

use Spryker\Glue\Kernel\AbstractFactory;
use Spryker\Glue\ProductConfigurationsPriceProductVolumesRestApi\Dependency\Service\ProductConfigurationsPriceProductVolumesRestApiToProductConfigurationServiceInterface;
use Spryker\Glue\ProductConfigurationsPriceProductVolumesRestApi\Dependency\Service\ProductConfigurationsPriceProductVolumesRestApiToUtilEncodingServiceInterface;
use Spryker\Glue\ProductConfigurationsPriceProductVolumesRestApi\Processor\Mapper\ProductConfigurationPriceProductVolumeMapper;
use Spryker\Glue\ProductConfigurationsPriceProductVolumesRestApi\Processor\Mapper\ProductConfigurationPriceProductVolumeMapperInterface;
use Spryker\Glue\ProductConfigurationsPriceProductVolumesRestApi\Processor\Mapper\RestProductConfigurationPriceProductVolumeMapper;
use Spryker\Glue\ProductConfigurationsPriceProductVolumesRestApi\Processor\Mapper\RestProductConfigurationPriceProductVolumeMapperInterface;

class ProductConfigurationsPriceProductVolumesRestApiFactory extends AbstractFactory
{
    public function createRestProductConfigurationPriceProductVolumeMapper(): RestProductConfigurationPriceProductVolumeMapperInterface
    {
        return new RestProductConfigurationPriceProductVolumeMapper(
            $this->getProductConfigurationService(),
            $this->getUtilEncodingService(),
        );
    }

    public function createProductConfigurationPriceProductVolumeMapper(): ProductConfigurationPriceProductVolumeMapperInterface
    {
        return new ProductConfigurationPriceProductVolumeMapper();
    }

    public function getProductConfigurationService(): ProductConfigurationsPriceProductVolumesRestApiToProductConfigurationServiceInterface
    {
        return $this->getProvidedDependency(ProductConfigurationsPriceProductVolumesRestApiDependencyProvider::SERVICE_PRODUCT_CONFIGURATION);
    }

    public function getUtilEncodingService(): ProductConfigurationsPriceProductVolumesRestApiToUtilEncodingServiceInterface
    {
        return $this->getProvidedDependency(ProductConfigurationsPriceProductVolumesRestApiDependencyProvider::SERVICE_UTIL_ENCODING);
    }
}

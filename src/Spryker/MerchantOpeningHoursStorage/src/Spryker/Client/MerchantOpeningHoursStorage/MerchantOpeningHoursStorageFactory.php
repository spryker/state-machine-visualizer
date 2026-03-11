<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Spryker Marketplace License Agreement. See LICENSE file.
 */

namespace Spryker\Client\MerchantOpeningHoursStorage;

use Spryker\Client\Kernel\AbstractFactory;
use Spryker\Client\MerchantOpeningHoursStorage\Dependency\Client\MerchantOpeningHoursStorageToStorageClientInterface;
use Spryker\Client\MerchantOpeningHoursStorage\Dependency\Service\MerchantOpeningHoursStorageToSynchronizationServiceInterface;
use Spryker\Client\MerchantOpeningHoursStorage\Dependency\Service\MerchantOpeningHoursStorageToUtilEncodingServiceInterface;
use Spryker\Client\MerchantOpeningHoursStorage\Mapper\MerchantOpeningHoursMapper;
use Spryker\Client\MerchantOpeningHoursStorage\Mapper\MerchantOpeningHoursMapperInterface;
use Spryker\Client\MerchantOpeningHoursStorage\Reader\Filter\DateScheduleFilter;
use Spryker\Client\MerchantOpeningHoursStorage\Reader\Filter\DateScheduleFilterInterface;
use Spryker\Client\MerchantOpeningHoursStorage\Reader\MerchantOpeningHoursStorageReader;
use Spryker\Client\MerchantOpeningHoursStorage\Reader\MerchantOpeningHoursStorageReaderInterface;

class MerchantOpeningHoursStorageFactory extends AbstractFactory
{
    public function createMerchantOpeningHoursStorageReader(): MerchantOpeningHoursStorageReaderInterface
    {
        return new MerchantOpeningHoursStorageReader(
            $this->getStorageClient(),
            $this->getSynchronizationService(),
            $this->createMerchantOpeningHoursMapper(),
            $this->getUtilEncodingService(),
            $this->createDateScheduleFilter(),
        );
    }

    public function createDateScheduleFilter(): DateScheduleFilterInterface
    {
        return new DateScheduleFilter();
    }

    public function createMerchantOpeningHoursMapper(): MerchantOpeningHoursMapperInterface
    {
        return new MerchantOpeningHoursMapper();
    }

    public function getStorageClient(): MerchantOpeningHoursStorageToStorageClientInterface
    {
        return $this->getProvidedDependency(MerchantOpeningHoursStorageDependencyProvider::CLIENT_STORAGE);
    }

    public function getSynchronizationService(): MerchantOpeningHoursStorageToSynchronizationServiceInterface
    {
        return $this->getProvidedDependency(MerchantOpeningHoursStorageDependencyProvider::SERVICE_SYNCHRONIZATION);
    }

    public function getUtilEncodingService(): MerchantOpeningHoursStorageToUtilEncodingServiceInterface
    {
        return $this->getProvidedDependency(MerchantOpeningHoursStorageDependencyProvider::SERVICE_UTIL_ENCODING);
    }
}

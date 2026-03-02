<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\PickingListPushNotification\Business;

use Spryker\Zed\Kernel\Business\AbstractBusinessFactory;
use Spryker\Zed\PickingListPushNotification\Business\Creator\PushNotificationCreator;
use Spryker\Zed\PickingListPushNotification\Business\Creator\PushNotificationCreatorInterface;
use Spryker\Zed\PickingListPushNotification\Business\Extractor\PickingListExtractor;
use Spryker\Zed\PickingListPushNotification\Business\Extractor\PickingListExtractorInterface;
use Spryker\Zed\PickingListPushNotification\Business\Filter\PickingListFilter;
use Spryker\Zed\PickingListPushNotification\Business\Filter\PickingListFilterInterface;
use Spryker\Zed\PickingListPushNotification\Business\Generator\PushNotificationPayloadGenerator;
use Spryker\Zed\PickingListPushNotification\Business\Generator\PushNotificationPayloadGeneratorInterface;
use Spryker\Zed\PickingListPushNotification\Business\Grouper\PickingListGrouper;
use Spryker\Zed\PickingListPushNotification\Business\Grouper\PickingListGrouperInterface;
use Spryker\Zed\PickingListPushNotification\Business\Grouper\WarehouseUserAssignmentGrouper;
use Spryker\Zed\PickingListPushNotification\Business\Grouper\WarehouseUserAssignmentGrouperInterface;
use Spryker\Zed\PickingListPushNotification\Business\Reader\WarehouseUserAssignmentReader;
use Spryker\Zed\PickingListPushNotification\Business\Reader\WarehouseUserAssignmentReaderInterface;
use Spryker\Zed\PickingListPushNotification\Business\Validator\PushNotificationSubscriptionWarehouseUserAssignmentValidator;
use Spryker\Zed\PickingListPushNotification\Business\Validator\PushNotificationSubscriptionWarehouseUserAssignmentValidatorInterface;
use Spryker\Zed\PickingListPushNotification\Dependency\Facade\PickingListPushNotificationToPushNotificationFacadeInterface;
use Spryker\Zed\PickingListPushNotification\Dependency\Facade\PickingListPushNotificationToWarehouseUserFacadeInterface;
use Spryker\Zed\PickingListPushNotification\PickingListPushNotificationDependencyProvider;

/**
 * @method \Spryker\Zed\PickingListPushNotification\PickingListPushNotificationConfig getConfig()
 */
class PickingListPushNotificationBusinessFactory extends AbstractBusinessFactory
{
    public function createPushNotificationCreator(): PushNotificationCreatorInterface
    {
        return new PushNotificationCreator(
            $this->createPickingListFilter(),
            $this->createPickingListGrouper(),
            $this->getConfig(),
            $this->createPushNotificationPayloadGenerator(),
            $this->getPushNotificationFacade(),
        );
    }

    public function createPushNotificationSubscriptionWarehouseUserAssignmentValidator(): PushNotificationSubscriptionWarehouseUserAssignmentValidatorInterface
    {
        return new PushNotificationSubscriptionWarehouseUserAssignmentValidator(
            $this->createWarehouseUserAssignmentReader(),
            $this->getConfig(),
        );
    }

    public function createPickingListGrouper(): PickingListGrouperInterface
    {
        return new PickingListGrouper();
    }

    public function createWarehouseUserAssignmentGrouper(): WarehouseUserAssignmentGrouperInterface
    {
        return new WarehouseUserAssignmentGrouper();
    }

    public function createPushNotificationPayloadGenerator(): PushNotificationPayloadGeneratorInterface
    {
        return new PushNotificationPayloadGenerator(
            $this->createPickingListExtractor(),
        );
    }

    public function createPickingListExtractor(): PickingListExtractorInterface
    {
        return new PickingListExtractor();
    }

    public function createPickingListFilter(): PickingListFilterInterface
    {
        return new PickingListFilter($this->getConfig());
    }

    public function createWarehouseUserAssignmentReader(): WarehouseUserAssignmentReaderInterface
    {
        return new WarehouseUserAssignmentReader(
            $this->getWarehouseUserFacade(),
            $this->createWarehouseUserAssignmentGrouper(),
        );
    }

    public function getWarehouseUserFacade(): PickingListPushNotificationToWarehouseUserFacadeInterface
    {
        return $this->getProvidedDependency(PickingListPushNotificationDependencyProvider::FACADE_WAREHOUSE_USER);
    }

    public function getPushNotificationFacade(): PickingListPushNotificationToPushNotificationFacadeInterface
    {
        return $this->getProvidedDependency(PickingListPushNotificationDependencyProvider::FACADE_PUSH_NOTIFICATION);
    }
}

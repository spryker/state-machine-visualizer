<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Glue\PickingListsUsersBackendApi;

use Spryker\Glue\Kernel\Backend\AbstractFactory;
use Spryker\Glue\PickingListsUsersBackendApi\Dependency\Facade\PickingListsUsersBackendApiToPickingListFacadeInterface;
use Spryker\Glue\PickingListsUsersBackendApi\Dependency\Resource\PickingListsUsersBackendApiToUsersBackendApiResourceInterface;
use Spryker\Glue\PickingListsUsersBackendApi\Processor\Expander\PickingListUsersResourceRelationshipExpander;
use Spryker\Glue\PickingListsUsersBackendApi\Processor\Expander\PickingListUsersResourceRelationshipExpanderInterface;
use Spryker\Glue\PickingListsUsersBackendApi\Processor\Filter\PickingListResourceFilter;
use Spryker\Glue\PickingListsUsersBackendApi\Processor\Filter\PickingListResourceFilterInterface;
use Spryker\Glue\PickingListsUsersBackendApi\Processor\Reader\PickingListUsersResourceRelationshipReader;
use Spryker\Glue\PickingListsUsersBackendApi\Processor\Reader\PickingListUsersResourceRelationshipReaderInterface;

class PickingListsUsersBackendApiFactory extends AbstractFactory
{
    public function createPickingListUsersResourceRelationshipExpander(): PickingListUsersResourceRelationshipExpanderInterface
    {
        return new PickingListUsersResourceRelationshipExpander(
            $this->createPickingListResourceFilter(),
            $this->createPickingListUsersResourceRelationshipReader(),
        );
    }

    public function createPickingListUsersResourceRelationshipReader(): PickingListUsersResourceRelationshipReaderInterface
    {
        return new PickingListUsersResourceRelationshipReader(
            $this->getPickingListFacade(),
            $this->getUsersBackendApiResource(),
        );
    }

    public function createPickingListResourceFilter(): PickingListResourceFilterInterface
    {
        return new PickingListResourceFilter();
    }

    public function getUsersBackendApiResource(): PickingListsUsersBackendApiToUsersBackendApiResourceInterface
    {
        return $this->getProvidedDependency(PickingListsUsersBackendApiDependencyProvider::RESOURCE_USERS_BACKEND_API);
    }

    public function getPickingListFacade(): PickingListsUsersBackendApiToPickingListFacadeInterface
    {
        return $this->getProvidedDependency(PickingListsUsersBackendApiDependencyProvider::FACADE_PICKING_LIST);
    }
}

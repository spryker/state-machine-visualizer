<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Glue\WarehouseUsersBackendApi;

use Spryker\Glue\Kernel\Backend\AbstractFactory;
use Spryker\Glue\WarehouseUsersBackendApi\Dependency\Facade\WarehouseUsersBackendApiToUserFacadeInterface;
use Spryker\Glue\WarehouseUsersBackendApi\Dependency\Facade\WarehouseUsersBackendApiToWarehouseUserFacadeInterface;
use Spryker\Glue\WarehouseUsersBackendApi\Processor\Creator\ResponseCreator;
use Spryker\Glue\WarehouseUsersBackendApi\Processor\Creator\ResponseCreatorInterface;
use Spryker\Glue\WarehouseUsersBackendApi\Processor\Creator\WarehouseUserAssignmentCreator;
use Spryker\Glue\WarehouseUsersBackendApi\Processor\Creator\WarehouseUserAssignmentCreatorInterface;
use Spryker\Glue\WarehouseUsersBackendApi\Processor\Deleter\WarehouseUserAssignmentDeleter;
use Spryker\Glue\WarehouseUsersBackendApi\Processor\Deleter\WarehouseUserAssignmentDeleterInterface;
use Spryker\Glue\WarehouseUsersBackendApi\Processor\Mapper\WarehouseUserAssignmentMapper;
use Spryker\Glue\WarehouseUsersBackendApi\Processor\Mapper\WarehouseUserAssignmentMapperInterface;
use Spryker\Glue\WarehouseUsersBackendApi\Processor\Reader\UserReader;
use Spryker\Glue\WarehouseUsersBackendApi\Processor\Reader\UserReaderInterface;
use Spryker\Glue\WarehouseUsersBackendApi\Processor\Reader\WarehouseUserAssignmentReader;
use Spryker\Glue\WarehouseUsersBackendApi\Processor\Reader\WarehouseUserAssignmentReaderInterface;
use Spryker\Glue\WarehouseUsersBackendApi\Processor\Updater\WarehouseUserAssignmentUpdater;
use Spryker\Glue\WarehouseUsersBackendApi\Processor\Updater\WarehouseUserAssignmentUpdaterInterface;
use Spryker\Glue\WarehouseUsersBackendApi\Processor\Validator\WarehouseUserAssignmentValidator;
use Spryker\Glue\WarehouseUsersBackendApi\Processor\Validator\WarehouseUserAssignmentValidatorInterface;

/**
 * @method \Spryker\Glue\WarehouseUsersBackendApi\WarehouseUsersBackendApiConfig getConfig()
 */
class WarehouseUsersBackendApiFactory extends AbstractFactory
{
    public function createWarehouseUserAssignmentReader(): WarehouseUserAssignmentReaderInterface
    {
        return new WarehouseUserAssignmentReader(
            $this->getWarehouseUserFacade(),
            $this->createUserReader(),
            $this->createResponseCreator(),
        );
    }

    public function createWarehouseUserAssignmentCreator(): WarehouseUserAssignmentCreatorInterface
    {
        return new WarehouseUserAssignmentCreator(
            $this->getWarehouseUserFacade(),
            $this->createWarehouseUserAssignmentValidator(),
            $this->createWarehouseUserAssignmentMapper(),
            $this->createResponseCreator(),
        );
    }

    public function createWarehouseUserAssignmentUpdater(): WarehouseUserAssignmentUpdaterInterface
    {
        return new WarehouseUserAssignmentUpdater(
            $this->getWarehouseUserFacade(),
            $this->createWarehouseUserAssignmentValidator(),
            $this->createWarehouseUserAssignmentMapper(),
            $this->createResponseCreator(),
        );
    }

    public function createWarehouseUserAssignmentDeleter(): WarehouseUserAssignmentDeleterInterface
    {
        return new WarehouseUserAssignmentDeleter(
            $this->getWarehouseUserFacade(),
            $this->createWarehouseUserAssignmentValidator(),
            $this->createUserReader(),
            $this->createResponseCreator(),
        );
    }

    public function createWarehouseUserAssignmentValidator(): WarehouseUserAssignmentValidatorInterface
    {
        return new WarehouseUserAssignmentValidator($this->createUserReader());
    }

    public function createUserReader(): UserReaderInterface
    {
        return new UserReader($this->getUserFacade());
    }

    public function createResponseCreator(): ResponseCreatorInterface
    {
        return new ResponseCreator(
            $this->createWarehouseUserAssignmentMapper(),
            $this->getConfig(),
        );
    }

    public function createWarehouseUserAssignmentMapper(): WarehouseUserAssignmentMapperInterface
    {
        return new WarehouseUserAssignmentMapper();
    }

    public function getWarehouseUserFacade(): WarehouseUsersBackendApiToWarehouseUserFacadeInterface
    {
        return $this->getProvidedDependency(WarehouseUsersBackendApiDependencyProvider::FACADE_WAREHOUSE_USER);
    }

    public function getUserFacade(): WarehouseUsersBackendApiToUserFacadeInterface
    {
        return $this->getProvidedDependency(WarehouseUsersBackendApiDependencyProvider::FACADE_USER);
    }
}

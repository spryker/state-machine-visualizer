<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\MerchantRelationshipSalesOrderThreshold\Persistence;

use Orm\Zed\MerchantRelationshipSalesOrderThreshold\Persistence\SpyMerchantRelationshipSalesOrderThresholdQuery;
use Spryker\Zed\Kernel\Persistence\AbstractPersistenceFactory;
use Spryker\Zed\MerchantRelationshipSalesOrderThreshold\Persistence\Propel\Mapper\MerchantRelationshipSalesOrderThresholdMapper;
use Spryker\Zed\MerchantRelationshipSalesOrderThreshold\Persistence\Propel\Mapper\MerchantRelationshipSalesOrderThresholdMapperInterface;

/**
 * @method \Spryker\Zed\MerchantRelationshipSalesOrderThreshold\MerchantRelationshipSalesOrderThresholdConfig getConfig()
 * @method \Spryker\Zed\MerchantRelationshipSalesOrderThreshold\Persistence\MerchantRelationshipSalesOrderThresholdEntityManagerInterface getEntityManager()
 * @method \Spryker\Zed\MerchantRelationshipSalesOrderThreshold\Persistence\MerchantRelationshipSalesOrderThresholdRepositoryInterface getRepository()
 */
class MerchantRelationshipSalesOrderThresholdPersistenceFactory extends AbstractPersistenceFactory
{
    public function createMerchantRelationshipSalesOrderThresholdQuery(): SpyMerchantRelationshipSalesOrderThresholdQuery
    {
        return SpyMerchantRelationshipSalesOrderThresholdQuery::create();
    }

    public function createMerchantRelationshipSalesOrderThresholdMapper(): MerchantRelationshipSalesOrderThresholdMapperInterface
    {
        return new MerchantRelationshipSalesOrderThresholdMapper();
    }
}

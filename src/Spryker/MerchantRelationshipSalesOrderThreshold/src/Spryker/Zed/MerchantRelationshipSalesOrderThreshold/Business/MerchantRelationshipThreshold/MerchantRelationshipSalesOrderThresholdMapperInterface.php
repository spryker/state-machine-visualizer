<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\MerchantRelationshipSalesOrderThreshold\Business\MerchantRelationshipThreshold;

use Generated\Shared\Transfer\MerchantRelationshipSalesOrderThresholdCollectionDeleteCriteriaTransfer;
use Generated\Shared\Transfer\MerchantRelationshipSalesOrderThresholdCollectionResponseTransfer;
use Generated\Shared\Transfer\MerchantRelationshipSalesOrderThresholdCollectionTransfer;
use Generated\Shared\Transfer\MerchantRelationshipSalesOrderThresholdCriteriaTransfer;
use Generated\Shared\Transfer\MerchantRelationshipTransfer;

interface MerchantRelationshipSalesOrderThresholdMapperInterface
{
    public function mapThresholdCollectionDeleteCriteriaToThresholdCriteria(
        MerchantRelationshipSalesOrderThresholdCollectionDeleteCriteriaTransfer $merchantRelationshipSalesOrderThresholdCollectionDeleteCriteriaTransfer,
        MerchantRelationshipSalesOrderThresholdCriteriaTransfer $merchantRelationshipSalesOrderThresholdCriteriaTransfer
    ): MerchantRelationshipSalesOrderThresholdCriteriaTransfer;

    public function mapThresholdCollectionToThresholdCollectionResponse(
        MerchantRelationshipSalesOrderThresholdCollectionTransfer $merchantRelationshipSalesOrderThresholdCollectionTransfer,
        MerchantRelationshipSalesOrderThresholdCollectionResponseTransfer $merchantRelationshipSalesOrderThresholdCollectionResponseTransfer
    ): MerchantRelationshipSalesOrderThresholdCollectionResponseTransfer;

    public function mapMerchantRelationshipToDeleteThresholdCollectionCriteria(
        MerchantRelationshipTransfer $merchantRelationshipTransfer,
        ?MerchantRelationshipSalesOrderThresholdCollectionDeleteCriteriaTransfer $merchantRelationshipSalesOrderThresholdCollectionDeleteCriteriaTransfer = null
    ): MerchantRelationshipSalesOrderThresholdCollectionDeleteCriteriaTransfer;
}

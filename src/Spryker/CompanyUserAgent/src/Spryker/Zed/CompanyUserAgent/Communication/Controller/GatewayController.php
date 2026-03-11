<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\CompanyUserAgent\Communication\Controller;

use Generated\Shared\Transfer\CompanyUserCollectionTransfer;
use Generated\Shared\Transfer\CompanyUserCriteriaTransfer;
use Spryker\Zed\Kernel\Communication\Controller\AbstractGatewayController;

/**
 * @method \Spryker\Zed\CompanyUserAgent\Business\CompanyUserAgentFacadeInterface getFacade()
 * @method \Spryker\Zed\CompanyUserAgent\Communication\CompanyUserAgentCommunicationFactory getFactory()
 */
class GatewayController extends AbstractGatewayController
{
    public function getCompanyUserCollectionByCriteriaAction(CompanyUserCriteriaTransfer $companyUserCriteriaTransfer): CompanyUserCollectionTransfer
    {
        return $this->getFacade()->getCompanyUserCollectionByCriteria($companyUserCriteriaTransfer);
    }
}

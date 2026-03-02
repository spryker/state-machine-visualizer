<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Glue\CompanyUserStorage\Processor\CompanyUser\Mapper;

use Generated\Shared\Transfer\CompanyUserStorageTransfer;
use Generated\Shared\Transfer\CompanyUserTransfer;

interface CompanyUserStorageMapperInterface
{
    public function mapCompanyUserStorageTransferToCompanyUserTransfer(
        CompanyUserStorageTransfer $companyUserStorageTransfer,
        CompanyUserTransfer $companyUserTransfer
    ): CompanyUserTransfer;
}

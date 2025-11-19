<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\CompanyRoleExtension\Dependency\Plugin;

use Generated\Shared\Transfer\CompanyRoleTransfer;

interface CompanyRolePostSavePluginInterface
{
    /**
     * Specification:
     * - This plugin is triggered after a company role is saved.
     * - Can be used to perform additional operations or modifications on the CompanyRoleTransfer object.
     *
     * @api
     *
     * @param \Generated\Shared\Transfer\CompanyRoleTransfer $companyRoleTransfer
     *
     * @return \Generated\Shared\Transfer\CompanyRoleTransfer
     */
    public function postSave(CompanyRoleTransfer $companyRoleTransfer): CompanyRoleTransfer;
}

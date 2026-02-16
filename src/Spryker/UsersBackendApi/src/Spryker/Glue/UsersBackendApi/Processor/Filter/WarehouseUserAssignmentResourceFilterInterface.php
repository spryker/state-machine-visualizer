<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Glue\UsersBackendApi\Processor\Filter;

interface WarehouseUserAssignmentResourceFilterInterface
{
    /**
     * @param array<\Generated\Shared\Transfer\GlueResourceTransfer> $glueResourceTransfers
     *
     * @return array<\Generated\Shared\Transfer\GlueResourceTransfer>
     */
    public function filterWarehouseUserAssignmentResources(array $glueResourceTransfers): array;
}

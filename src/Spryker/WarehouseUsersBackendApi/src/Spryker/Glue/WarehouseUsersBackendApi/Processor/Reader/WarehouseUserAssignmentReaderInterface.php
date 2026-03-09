<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Glue\WarehouseUsersBackendApi\Processor\Reader;

use Generated\Shared\Transfer\GlueRequestTransfer;
use Generated\Shared\Transfer\GlueResponseTransfer;

interface WarehouseUserAssignmentReaderInterface
{
    public function getWarehouseUserAssignment(GlueRequestTransfer $glueRequestTransfer): GlueResponseTransfer;

    public function getWarehouseUserAssignmentCollection(GlueRequestTransfer $glueRequestTransfer): GlueResponseTransfer;
}

<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Glue\ServicePointsBackendApi\Processor\Reader;

use Generated\Shared\Transfer\GlueRequestTransfer;
use Generated\Shared\Transfer\GlueResponseTransfer;

interface ServiceReaderInterface
{
    public function getServiceCollection(GlueRequestTransfer $glueRequestTransfer): GlueResponseTransfer;

    public function getService(GlueRequestTransfer $glueRequestTransfer): GlueResponseTransfer;
}

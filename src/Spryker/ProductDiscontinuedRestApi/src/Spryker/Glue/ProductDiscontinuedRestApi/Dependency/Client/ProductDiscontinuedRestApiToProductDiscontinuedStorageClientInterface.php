<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Glue\ProductDiscontinuedRestApi\Dependency\Client;

use Generated\Shared\Transfer\ProductDiscontinuedStorageTransfer;

interface ProductDiscontinuedRestApiToProductDiscontinuedStorageClientInterface
{
    public function findProductDiscontinuedStorage(string $concreteSku, string $locale): ?ProductDiscontinuedStorageTransfer;
}

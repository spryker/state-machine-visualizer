<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Service\ProductOffer\Expander;

use Generated\Shared\Transfer\ItemTransfer;

interface OriginalSalesOrderItemGroupKeyExpanderInterface
{
    public function expandGroupKey(string $groupKey, ItemTransfer $itemTransfer): string;
}

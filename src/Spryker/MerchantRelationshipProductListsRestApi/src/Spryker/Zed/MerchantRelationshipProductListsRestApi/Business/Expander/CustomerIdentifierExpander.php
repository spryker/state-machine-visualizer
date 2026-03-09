<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\MerchantRelationshipProductListsRestApi\Business\Expander;

use Generated\Shared\Transfer\CustomerIdentifierTransfer;
use Generated\Shared\Transfer\CustomerTransfer;

class CustomerIdentifierExpander implements CustomerIdentifierExpanderInterface
{
    public function expandCustomerIdentifierWithCustomerProductListCollection(
        CustomerIdentifierTransfer $customerIdentifierTransfer,
        CustomerTransfer $customerTransfer
    ): CustomerIdentifierTransfer {
        $customerProductListCollectionTransfer = $customerTransfer->getCustomerProductListCollection();

        if (!$customerProductListCollectionTransfer) {
            return $customerIdentifierTransfer;
        }

        return $customerIdentifierTransfer->setCustomerProductListCollection($customerProductListCollectionTransfer);
    }
}

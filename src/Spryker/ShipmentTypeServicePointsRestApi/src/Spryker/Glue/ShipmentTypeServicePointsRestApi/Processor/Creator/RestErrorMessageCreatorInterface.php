<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Glue\ShipmentTypeServicePointsRestApi\Processor\Creator;

use Generated\Shared\Transfer\RestErrorMessageTransfer;

interface RestErrorMessageCreatorInterface
{
    public function createServicePointNotProvidedErrorMessage(): RestErrorMessageTransfer;

    public function createServicePointShouldNotBeProvidedErrorMessage(): RestErrorMessageTransfer;

    public function createServicePointForItemShouldNotBeProvidedErrorMessage(string $itemGroupKey): RestErrorMessageTransfer;

    public function createServicePointAddressMissingErrorMessage(string $servicePointUuid): RestErrorMessageTransfer;

    public function createCustomerDataMissingErrorMessage(): RestErrorMessageTransfer;

    /**
     * @param array<string> $itemGroupKeys
     *
     * @return \Generated\Shared\Transfer\RestErrorMessageTransfer
     */
    public function createItemShippingAddressMissingErrorMessage(array $itemGroupKeys): RestErrorMessageTransfer;

    public function createOnlyOneServicePointShouldBeSelectedErrorMessage(): RestErrorMessageTransfer;
}

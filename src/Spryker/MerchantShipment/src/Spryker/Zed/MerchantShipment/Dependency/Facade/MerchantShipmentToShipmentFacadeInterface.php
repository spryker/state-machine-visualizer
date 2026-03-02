<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Spryker Marketplace License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\MerchantShipment\Dependency\Facade;

use Generated\Shared\Transfer\ShipmentMethodTransfer;

interface MerchantShipmentToShipmentFacadeInterface
{
    public function findShipmentMethodByName(string $shipmentMethodName): ?ShipmentMethodTransfer;
}

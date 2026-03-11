<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Glue\PushNotificationsBackendApi\Processor\Mapper;

use Generated\Shared\Transfer\PushNotificationProvidersBackendApiAttributesTransfer;
use Generated\Shared\Transfer\PushNotificationProviderTransfer;

class PushNotificationProviderMapper implements PushNotificationProviderMapperInterface
{
    public function mapPushNotificationProviderTransferToPushNotificationProvidersBackendApiAttributesTransfer(
        PushNotificationProviderTransfer $pushNotificationProviderTransfer,
        PushNotificationProvidersBackendApiAttributesTransfer $pushNotificationProvidersBackendApiAttributesTransfer
    ): PushNotificationProvidersBackendApiAttributesTransfer {
        return $pushNotificationProvidersBackendApiAttributesTransfer->fromArray(
            $pushNotificationProviderTransfer->toArray(),
            true,
        );
    }

    public function mapPushNotificationProvidersBackendApiAttributesTransferToPushNotificationProviderTransfer(
        PushNotificationProvidersBackendApiAttributesTransfer $pushNotificationProvidersBackendApiAttributesTransfer,
        PushNotificationProviderTransfer $pushNotificationProviderTransfer
    ): PushNotificationProviderTransfer {
        $servicePointsBackendApiAttributesData = array_filter(
            $pushNotificationProvidersBackendApiAttributesTransfer->modifiedToArray(),
            function ($value) {
                return $value !== null;
            },
        );

        return $pushNotificationProviderTransfer->fromArray($servicePointsBackendApiAttributesData, true);
    }
}

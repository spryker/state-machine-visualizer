<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Glue\PushNotificationsBackendApi\Processor\Mapper;

use Generated\Shared\Transfer\PushNotificationProvidersBackendApiAttributesTransfer;
use Generated\Shared\Transfer\PushNotificationProviderTransfer;

interface PushNotificationProviderMapperInterface
{
    public function mapPushNotificationProviderTransferToPushNotificationProvidersBackendApiAttributesTransfer(
        PushNotificationProviderTransfer $pushNotificationProviderTransfer,
        PushNotificationProvidersBackendApiAttributesTransfer $pushNotificationProvidersBackendApiAttributesTransfer
    ): PushNotificationProvidersBackendApiAttributesTransfer;

    public function mapPushNotificationProvidersBackendApiAttributesTransferToPushNotificationProviderTransfer(
        PushNotificationProvidersBackendApiAttributesTransfer $pushNotificationProvidersBackendApiAttributesTransfer,
        PushNotificationProviderTransfer $pushNotificationProviderTransfer
    ): PushNotificationProviderTransfer;
}

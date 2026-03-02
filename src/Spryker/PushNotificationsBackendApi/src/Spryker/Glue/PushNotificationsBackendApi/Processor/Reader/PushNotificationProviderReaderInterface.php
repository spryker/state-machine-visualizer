<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Glue\PushNotificationsBackendApi\Processor\Reader;

use Generated\Shared\Transfer\GlueRequestTransfer;
use Generated\Shared\Transfer\GlueResponseTransfer;
use Generated\Shared\Transfer\PushNotificationProviderTransfer;

interface PushNotificationProviderReaderInterface
{
    public function getPushNotificationProviderCollection(GlueRequestTransfer $glueRequestTransfer): GlueResponseTransfer;

    public function getPushNotificationProvider(GlueRequestTransfer $glueRequestTransfer): GlueResponseTransfer;

    public function findPushNotificationProviderByUuid(string $uuid): ?PushNotificationProviderTransfer;
}

<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ResourceShare\Persistence;

use Generated\Shared\Transfer\ResourceShareTransfer;

interface ResourceShareEntityManagerInterface
{
    public function createResourceShare(ResourceShareTransfer $resourceShareTransfer): ResourceShareTransfer;

    public function buildResourceShare(ResourceShareTransfer $resourceShareTransfer): ResourceShareTransfer;
}

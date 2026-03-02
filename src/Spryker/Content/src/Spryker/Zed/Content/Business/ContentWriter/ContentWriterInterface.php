<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\Content\Business\ContentWriter;

use Generated\Shared\Transfer\ContentTransfer;

interface ContentWriterInterface
{
    public function create(ContentTransfer $contentTransfer): ContentTransfer;

    public function update(ContentTransfer $contentTransfer): ContentTransfer;
}

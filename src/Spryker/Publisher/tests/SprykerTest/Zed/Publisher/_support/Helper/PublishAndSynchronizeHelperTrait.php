<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\Publisher\Helper;

use Codeception\Module;

trait PublishAndSynchronizeHelperTrait
{
    protected function getPublishAndSynchronizeHelper(): PublishAndSynchronizeHelper
    {
        /** @var \SprykerTest\Zed\Publisher\Helper\PublishAndSynchronizeHelper $publishAndSynchronizeHelper */
        $publishAndSynchronizeHelper = $this->getModule('\\' . PublishAndSynchronizeHelper::class);

        return $publishAndSynchronizeHelper;
    }

    abstract protected function getModule(string $name): Module;
}

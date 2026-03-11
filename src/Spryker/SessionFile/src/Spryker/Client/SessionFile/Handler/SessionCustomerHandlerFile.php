<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Client\SessionFile\Handler;

use Spryker\Client\SessionFile\SessionFileConfig;
use Spryker\Shared\SessionFile\Handler\AbstractSessionAccountHandlerFile;
use Spryker\Shared\SessionFile\Hasher\HasherInterface;

class SessionCustomerHandlerFile extends AbstractSessionAccountHandlerFile
{
    /**
     * @var \Spryker\Client\SessionFile\SessionFileConfig
     */
    protected $sessionFileConfig;

    public function __construct(HasherInterface $hasher, SessionFileConfig $sessionFileConfig)
    {
        parent::__construct($hasher);
        $this->sessionFileConfig = $sessionFileConfig;
    }

    protected function getAccountType(): string
    {
        return 'customer';
    }

    protected function getActiveSessionFilePath(): string
    {
        return $this->sessionFileConfig->getActiveSessionFilePath();
    }
}

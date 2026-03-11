<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Service\UtilEncryption\EncryptInitVector;

interface OpenSslEncryptInitVectorGeneratorInterface
{
    public function generateOpenSslEncryptInitVector(?string $encryptionMethod = null): string;

    public function generateByteStringOpenSslEncryptInitVector(?string $encryptionMethod = null): string;
}

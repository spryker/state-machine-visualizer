<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\Vault\Dependency\Service;

interface VaultToUtilEncryptionServiceInterface
{
    public function generateOpenSslEncryptInitVector(?string $encryptionMethod = null): string;

    public function generateByteStringOpenSslEncryptInitVector(?string $encryptionMethod = null): string;

    public function decryptOpenSsl(string $cipherText, string $initVector, string $encryptionKey, ?string $encryptionMethod = null): string;

    public function encryptOpenSsl(string $plainText, string $initVector, string $encryptionKey, ?string $encryptionMethod = null): string;
}

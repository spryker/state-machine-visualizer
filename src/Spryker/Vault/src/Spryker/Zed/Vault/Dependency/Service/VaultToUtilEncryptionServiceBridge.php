<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\Vault\Dependency\Service;

class VaultToUtilEncryptionServiceBridge implements VaultToUtilEncryptionServiceInterface
{
    /**
     * @var \Spryker\Service\UtilEncryption\UtilEncryptionServiceInterface
     */
    protected $utilEncryptionService;

    /**
     * @param \Spryker\Service\UtilEncryption\UtilEncryptionServiceInterface $utilEncryptionService
     */
    public function __construct($utilEncryptionService)
    {
        $this->utilEncryptionService = $utilEncryptionService;
    }

    public function generateOpenSslEncryptInitVector(?string $encryptionMethod = null): string
    {
        return $this->utilEncryptionService->generateOpenSslEncryptInitVector($encryptionMethod);
    }

    public function generateByteStringOpenSslEncryptInitVector(?string $encryptionMethod = null): string
    {
        return $this->utilEncryptionService->generateByteStringOpenSslEncryptInitVector($encryptionMethod);
    }

    public function decryptOpenSsl(string $cipherText, string $initVector, string $encryptionKey, ?string $encryptionMethod = null): string
    {
        return $this->utilEncryptionService->decryptOpenSsl($cipherText, $initVector, $encryptionKey, $encryptionMethod);
    }

    public function encryptOpenSsl(string $plainText, string $initVector, string $encryptionKey, ?string $encryptionMethod = null): string
    {
        return $this->utilEncryptionService->encryptOpenSsl($plainText, $initVector, $encryptionKey, $encryptionMethod);
    }
}

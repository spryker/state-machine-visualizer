<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\Vault\Business\Converter;

interface InitialVectorConverterInterface
{
    public function convertToHex(string $initialVector): string;

    public function convertToBin(string $initialVector): string;
}

<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductDiscontinuedProductLabelConnector\Business\ProductDiscontinuedProductLabelWriter;

interface ProductDiscontinuedProductLabelWriterInterface
{
    public function updateAbstractProductWithDiscontinuedLabel(int $idProduct): void;

    public function removeProductAbstractRelationsForLabel(int $idProduct): void;

    /**
     * @param array<int> $productConcreteIds
     *
     * @return void
     */
    public function removeProductAbstractRelationsForLabelInBulk(array $productConcreteIds): void;
}

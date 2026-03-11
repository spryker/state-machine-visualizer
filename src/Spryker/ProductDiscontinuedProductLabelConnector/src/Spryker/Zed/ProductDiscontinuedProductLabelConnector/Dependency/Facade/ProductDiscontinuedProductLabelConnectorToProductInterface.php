<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductDiscontinuedProductLabelConnector\Dependency\Facade;

interface ProductDiscontinuedProductLabelConnectorToProductInterface
{
    public function findProductAbstractIdByConcreteId(int $idConcrete): ?int;

    /**
     * @param int $idProductAbstract
     *
     * @return array<int>
     */
    public function findProductConcreteIdsByAbstractProductId(int $idProductAbstract): array;

    public function getProductAbstractIdsByProductConcreteIds(array $productConcreteIds): array;
}

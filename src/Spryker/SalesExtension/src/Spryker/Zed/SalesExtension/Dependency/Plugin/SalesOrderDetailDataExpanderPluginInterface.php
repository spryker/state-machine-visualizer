<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\SalesExtension\Dependency\Plugin;

use Generated\Shared\Transfer\OrderTransfer;

/**
 * Provides capability to expand order detail data for the order detail page.
 *
 * Implement this plugin to add additional data that will be passed to the order detail template.
 */
interface SalesOrderDetailDataExpanderPluginInterface
{
    /**
     * Specification:
     * - Expands order detail page data with additional information.
     * - The returned array will be merged with the existing order detail data.
     * - All returned keys will be available as variables in the order detail template.
     *
     * @api
     *
     * @param \Generated\Shared\Transfer\OrderTransfer $orderTransfer
     * @param array<string, mixed> $orderDetailData
     *
     * @return array<string, mixed>
     */
    public function expand(OrderTransfer $orderTransfer, array $orderDetailData): array;
}

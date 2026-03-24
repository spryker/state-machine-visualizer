<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\SalesExtension\Dependency\Plugin;

use Generated\Shared\Transfer\OrderTransfer;
use Symfony\Component\HttpFoundation\Request;

/**
 * Specification:
 * - This plugin is used to render blocks on the sales detail page.
 * - The plugin should check if it can render the block for the given URL.
 * - The controller resolves the template and data from the plugin and renders the block.
 */
interface SalesDetailBlockRendererPluginInterface
{
    /**
     * Specification:
     * - Checks if the plugin can render the block for the given URL.
     *
     * @api
     *
     * @param string $blockUrl
     *
     * @return bool
     */
    public function isApplicable(string $blockUrl): bool;

    /**
     * Specification:
     * - Returns the Twig template path for the given block URL.
     *
     * @api
     *
     * @param string $blockUrl
     *
     * @return string
     */
    public function getTemplatePath(string $blockUrl): string;

    /**
     * Specification:
     * - Returns the template data for rendering the block.
     *
     * @api
     *
     * @param \Symfony\Component\HttpFoundation\Request $request
     * @param \Generated\Shared\Transfer\OrderTransfer $orderTransfer
     * @param string $blockUrl
     *
     * @return array<string, mixed>
     */
    public function getData(Request $request, OrderTransfer $orderTransfer, string $blockUrl): array;
}

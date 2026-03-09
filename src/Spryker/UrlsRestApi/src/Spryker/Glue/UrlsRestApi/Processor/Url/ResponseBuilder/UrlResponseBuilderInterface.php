<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Glue\UrlsRestApi\Processor\Url\ResponseBuilder;

use Generated\Shared\Transfer\RestUrlResolverAttributesTransfer;
use Spryker\Glue\GlueApplication\Rest\JsonApi\RestResponseInterface;

interface UrlResponseBuilderInterface
{
    public function createUrlRequestParamMissingErrorResponse(): RestResponseInterface;

    public function createUrlNotFoundErrorResponse(): RestResponseInterface;

    public function createUrlResolverResourceResponse(
        RestUrlResolverAttributesTransfer $restUrlResolverAttributesTransfer
    ): RestResponseInterface;
}

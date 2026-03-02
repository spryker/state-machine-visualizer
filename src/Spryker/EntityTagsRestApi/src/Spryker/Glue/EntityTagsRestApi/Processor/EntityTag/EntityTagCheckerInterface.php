<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Glue\EntityTagsRestApi\Processor\EntityTag;

interface EntityTagCheckerInterface
{
    public function isEntityTagValidationNeeded(string $httpMethod, string $resourceType): bool;

    public function isMethodApplicableForAddingEntityTagHeader(string $httpMethod, string $resourceType): bool;
}

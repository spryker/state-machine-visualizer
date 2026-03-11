<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Glue\EntityTagsRestApi\Processor\EntityTag;

use Spryker\Glue\EntityTagsRestApi\EntityTagsRestApiConfig;
use Symfony\Component\HttpFoundation\Request;

class EntityTagChecker implements EntityTagCheckerInterface
{
    /**
     * @var \Spryker\Glue\EntityTagsRestApi\EntityTagsRestApiConfig
     */
    protected $entityTagsRestApiConfig;

    public function __construct(EntityTagsRestApiConfig $entityTagsRestApiConfig)
    {
        $this->entityTagsRestApiConfig = $entityTagsRestApiConfig;
    }

    public function isEntityTagValidationNeeded(string $httpMethod, string $resourceType): bool
    {
        return ($httpMethod === Request::METHOD_PATCH && $this->isEntityTagRequired($resourceType));
    }

    public function isMethodApplicableForAddingEntityTagHeader(string $httpMethod, string $resourceType): bool
    {
        return (
            $this->isEntityTagRequired($resourceType) && in_array($httpMethod, [
                Request::METHOD_GET,
                Request::METHOD_POST,
                Request::METHOD_PATCH,
            ])
        );
    }

    protected function isEntityTagRequired(string $resourceType): bool
    {
        return in_array($resourceType, $this->entityTagsRestApiConfig->getEntityTagRequiredResources());
    }
}

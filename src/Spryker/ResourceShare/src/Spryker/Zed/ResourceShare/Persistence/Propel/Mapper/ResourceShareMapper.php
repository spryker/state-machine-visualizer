<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ResourceShare\Persistence\Propel\Mapper;

use Generated\Shared\Transfer\ResourceShareDataTransfer;
use Generated\Shared\Transfer\ResourceShareTransfer;
use Orm\Zed\ResourceShare\Persistence\SpyResourceShare;
use Spryker\Zed\ResourceShare\Dependency\Service\ResourceShareToUtilEncodingServiceInterface;

class ResourceShareMapper
{
    /**
     * @var \Spryker\Zed\ResourceShare\Dependency\Service\ResourceShareToUtilEncodingServiceInterface
     */
    protected $utilEncodingService;

    public function __construct(ResourceShareToUtilEncodingServiceInterface $utilEncodingService)
    {
        $this->utilEncodingService = $utilEncodingService;
    }

    public function mapResourceShareEntityToResourceShareTransfer(SpyResourceShare $resourceShareEntity): ResourceShareTransfer
    {
        $resourceShareTransfer = (new ResourceShareTransfer())
            ->fromArray($resourceShareEntity->toArray(), true);

        if (!$resourceShareEntity->getResourceData()) {
            return $resourceShareTransfer;
        }

        return $resourceShareTransfer->setResourceShareData(
            $this->mapResourceDataToResourceShareDataTransfer($resourceShareEntity->getResourceData()),
        );
    }

    public function mapResourceShareTransferToResourceShareEntity(ResourceShareTransfer $resourceShareTransfer): SpyResourceShare
    {
        $resourceShareEntity = new SpyResourceShare();
        $resourceShareEntity->fromArray($resourceShareTransfer->toArray());

        $resourceShareDataTransfer = $resourceShareTransfer->getResourceShareData();
        if ($resourceShareDataTransfer) {
            $resourceShareEntity->setResourceData(
                $this->mapResourceShareDataTransferToResourceData($resourceShareDataTransfer),
            );
        }

        return $resourceShareEntity;
    }

    protected function mapResourceShareDataTransferToResourceData(ResourceShareDataTransfer $resourceShareDataTransfer): ?string
    {
        return $this->utilEncodingService->encodeJson(
            $resourceShareDataTransfer->modifiedToArray(),
        );
    }

    protected function mapResourceDataToResourceShareDataTransfer(string $resourceData): ResourceShareDataTransfer
    {
        $decodedResourceData = $this->utilEncodingService->decodeJson($resourceData, true) ?: [];

        return (new ResourceShareDataTransfer())
            ->fromArray($decodedResourceData, true);
    }
}

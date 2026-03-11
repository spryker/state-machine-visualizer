<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\Content\Business\ContentReader;

use Generated\Shared\Transfer\ContentTransfer;
use Spryker\Zed\Content\Persistence\ContentRepositoryInterface;

class ContentReader implements ContentReaderInterface
{
    /**
     * @var \Spryker\Zed\Content\Persistence\ContentRepositoryInterface
     */
    protected $contentRepository;

    public function __construct(ContentRepositoryInterface $contentRepository)
    {
        $this->contentRepository = $contentRepository;
    }

    public function findContentById(int $idContent): ?ContentTransfer
    {
        return $this->contentRepository->findContentById($idContent);
    }

    public function findContentByKey(string $contentKey): ?ContentTransfer
    {
        return $this->contentRepository->findContentByKey($contentKey);
    }
}

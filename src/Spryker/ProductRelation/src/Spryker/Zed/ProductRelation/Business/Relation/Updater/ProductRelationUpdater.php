<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductRelation\Business\Relation\Updater;

use Generated\Shared\Transfer\MessageTransfer;
use Generated\Shared\Transfer\ProductRelationResponseTransfer;
use Generated\Shared\Transfer\ProductRelationTransfer;
use Generated\Shared\Transfer\StoreRelationTransfer;
use Spryker\Shared\ProductRelation\ProductRelationConstants;
use Spryker\Zed\Kernel\Persistence\EntityManager\TransactionTrait;
use Spryker\Zed\ProductRelation\Dependency\Facade\ProductRelationToTouchInterface;
use Spryker\Zed\ProductRelation\Persistence\ProductRelationEntityManagerInterface;

class ProductRelationUpdater implements ProductRelationUpdaterInterface
{
    use TransactionTrait;

    /**
     * @var string
     */
    protected const MESSAGE_UPDATE_ERROR = 'It is impossible to update product relation #%d';

    /**
     * @var \Spryker\Zed\ProductRelation\Persistence\ProductRelationEntityManagerInterface
     */
    protected $productRelationEntityManager;

    /**
     * @var \Spryker\Zed\ProductRelation\Business\Relation\Updater\RelatedProductUpdaterInterface
     */
    protected $relatedProductsUpdater;

    /**
     * @var \Spryker\Zed\ProductRelation\Dependency\Facade\ProductRelationToTouchInterface
     */
    protected $touchFacade;

    /**
     * @var \Spryker\Zed\ProductRelation\Business\Relation\Updater\ProductRelationStoreRelationUpdaterInterface
     */
    protected $productRelationStoreRelationUpdater;

    public function __construct(
        ProductRelationEntityManagerInterface $productRelationEntityManager,
        RelatedProductUpdaterInterface $relatedProductsUpdater,
        ProductRelationToTouchInterface $touchFacade,
        ProductRelationStoreRelationUpdaterInterface $productRelationStoreRelationUpdater
    ) {
        $this->productRelationEntityManager = $productRelationEntityManager;
        $this->relatedProductsUpdater = $relatedProductsUpdater;
        $this->touchFacade = $touchFacade;
        $this->productRelationStoreRelationUpdater = $productRelationStoreRelationUpdater;
    }

    public function updateProductRelation(ProductRelationTransfer $productRelationTransfer): ProductRelationResponseTransfer
    {
        return $this->getTransactionHandler()->handleTransaction(function () use ($productRelationTransfer) {
            return $this->executeUpdateProductRelationTransaction($productRelationTransfer);
        });
    }

    protected function executeUpdateProductRelationTransaction(
        ProductRelationTransfer $productRelationTransfer
    ): ProductRelationResponseTransfer {
        $this->assertUpdateRelation($productRelationTransfer);
        $idProductRelation = $productRelationTransfer->getIdProductRelation();
        $storeRelationTransfer = $productRelationTransfer->getStoreRelation()
            ->setIdEntity($productRelationTransfer->getIdProductRelation());
        $productRelationResponseTransfer = $this->createProductRelationResponseTransfer();

        $productRelationTransfer = $this->updateProductRelationWithRelationType($productRelationTransfer);

        if (!$productRelationTransfer) {
            return $productRelationResponseTransfer
                ->addMessage($this->createErrorMessageTransfer(sprintf(static::MESSAGE_UPDATE_ERROR, $idProductRelation)));
        }

        $this->removeRelatedProducts($productRelationTransfer->getIdProductRelation());
        $this->updateRelatedProducts($productRelationTransfer);
        $this->updateStoreRelation($storeRelationTransfer);

        $this->touchRelationActive($productRelationTransfer->getFkProductAbstract());

        return $productRelationResponseTransfer
            ->setIsSuccessful(true)
            ->setProductRelation($productRelationTransfer);
    }

    protected function updateStoreRelation(StoreRelationTransfer $storeRelationTransfer): void
    {
        $this->productRelationStoreRelationUpdater->update($storeRelationTransfer);
    }

    protected function updateRelatedProducts(ProductRelationTransfer $productRelationTransfer): void
    {
        $this->relatedProductsUpdater->updateAllRelatedProducts($productRelationTransfer);
    }

    protected function removeRelatedProducts(int $idProductRelation): void
    {
        $this->productRelationEntityManager->removeRelatedProductsByIdProductRelation(
            $idProductRelation,
        );
    }

    protected function updateProductRelationWithRelationType(
        ProductRelationTransfer $productRelationTransfer
    ): ?ProductRelationTransfer {
        $productRelationTypeTransfer = $this->productRelationEntityManager->saveProductRelationType(
            $productRelationTransfer->getProductRelationType(),
        );
        $productRelationTransfer->setProductRelationType($productRelationTypeTransfer);

        return $this->productRelationEntityManager
            ->updateProductRelation($productRelationTransfer);
    }

    protected function createProductRelationResponseTransfer(): ProductRelationResponseTransfer
    {
        return (new ProductRelationResponseTransfer())
            ->setIsSuccessful(false);
    }

    protected function assertUpdateRelation(ProductRelationTransfer $productRelationTransfer): void
    {
        $productRelationTransfer->requireIdProductRelation()
            ->requireFkProductAbstract();
    }

    protected function createErrorMessageTransfer(string $message): MessageTransfer
    {
        return (new MessageTransfer())->setValue($message);
    }

    /**
     * @param int $idProductAbstract
     *
     * @return void
     */
    protected function touchRelationActive($idProductAbstract): void
    {
        $this->touchFacade->touchActive(
            ProductRelationConstants::RESOURCE_TYPE_PRODUCT_RELATION,
            $idProductAbstract,
        );
    }
}

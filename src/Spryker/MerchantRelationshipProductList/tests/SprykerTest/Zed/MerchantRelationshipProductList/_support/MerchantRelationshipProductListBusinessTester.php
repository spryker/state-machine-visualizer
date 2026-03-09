<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\MerchantRelationshipProductList;

use Codeception\Actor;
use Generated\Shared\Transfer\CompanyBusinessUnitTransfer;
use Generated\Shared\Transfer\MerchantRelationshipTransfer;
use Generated\Shared\Transfer\ProductListTransfer;
use Orm\Zed\ProductList\Persistence\SpyProductListQuery;
use Spryker\Zed\MerchantRelationship\Business\MerchantRelationshipFacadeInterface;
use Spryker\Zed\ProductList\Business\ProductListFacadeInterface;

/**
 * @method void wantToTest($text)
 * @method void wantTo($text)
 * @method void execute($callable)
 * @method void expectTo($prediction)
 * @method void expect($prediction)
 * @method void amGoingTo($argumentation)
 * @method void am($role)
 * @method void lookForwardTo($achieveValue)
 * @method void comment($description)
 * @method \Codeception\Lib\Friend haveFriend($name, $actorClass = null)
 * @method \Spryker\Zed\MerchantRelationshipProductList\Business\MerchantRelationshipProductListFacadeInterface getFacade()
 *
 * @SuppressWarnings(PHPMD)
 */
class MerchantRelationshipProductListBusinessTester extends Actor
{
    use _generated\MerchantRelationshipProductListBusinessTesterActions;

    public function getMerchantRelationshipFacade(): MerchantRelationshipFacadeInterface
    {
        return $this->getLocator()->merchantRelationship()->facade();
    }

    public function getProductListFacade(): ProductListFacadeInterface
    {
        return $this->getLocator()->productList()->facade();
    }

    public function createMerchantRelationship(): MerchantRelationshipTransfer
    {
        $merchantTransfer = $this->haveMerchant();
        $companyBusinessUnitTransfer = $this->haveCompanyBusinessUnit([
            CompanyBusinessUnitTransfer::FK_COMPANY => $this->haveCompany()->getIdCompany(),
        ]);

        return $this->haveMerchantRelationship([
            MerchantRelationshipTransfer::MERCHANT => $merchantTransfer->toArray(),
            MerchantRelationshipTransfer::OWNER_COMPANY_BUSINESS_UNIT => $companyBusinessUnitTransfer->toArray(),
        ]);
    }

    public function findProductListById(int $idProductList): ?ProductListTransfer
    {
        return $this->getLocator()
            ->productList()
            ->facade()
            ->getProductListById(
                (new ProductListTransfer())
                    ->setIdProductList($idProductList),
            );
    }

    public function createProductListWithMerchantRelationship(MerchantRelationshipTransfer $merchantRelationship): ProductListTransfer
    {
        $productList = $this->haveProductList();
        $productList->setFkMerchantRelationship($merchantRelationship->getIdMerchantRelationship());

        return $this->getProductListFacade()->saveProductList($productList);
    }

    public function clearProductListTable(): void
    {
        $this->getProductListQuery()
            ->deleteAll();
    }

    public function truncateProductListTableRelations(): void
    {
        $this->truncateTableRelations($this->getProductListQuery());
    }

    protected function getProductListQuery(): SpyProductListQuery
    {
        return SpyProductListQuery::create();
    }
}

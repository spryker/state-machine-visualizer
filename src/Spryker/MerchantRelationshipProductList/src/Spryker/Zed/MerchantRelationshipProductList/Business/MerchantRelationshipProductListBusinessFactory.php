<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\MerchantRelationshipProductList\Business;

use Spryker\Zed\Kernel\Business\AbstractBusinessFactory;
use Spryker\Zed\MerchantRelationshipProductList\Business\Checker\ProductListDeleteChecker;
use Spryker\Zed\MerchantRelationshipProductList\Business\Checker\ProductListDeleteCheckerInterface;
use Spryker\Zed\MerchantRelationshipProductList\Business\CustomerExpander\CustomerExpander;
use Spryker\Zed\MerchantRelationshipProductList\Business\CustomerExpander\CustomerExpanderInterface;
use Spryker\Zed\MerchantRelationshipProductList\Business\Expander\MerchantRelationshipProductListExpander;
use Spryker\Zed\MerchantRelationshipProductList\Business\Expander\MerchantRelationshipProductListExpanderInterface;
use Spryker\Zed\MerchantRelationshipProductList\Business\ProductList\ProductListReader;
use Spryker\Zed\MerchantRelationshipProductList\Business\ProductList\ProductListReaderInterface;
use Spryker\Zed\MerchantRelationshipProductList\Business\ProductList\ProductListWriter;
use Spryker\Zed\MerchantRelationshipProductList\Business\ProductList\ProductListWriterInterface;
use Spryker\Zed\MerchantRelationshipProductList\Business\Reader\MerchantRelationshipReader;
use Spryker\Zed\MerchantRelationshipProductList\Business\Reader\MerchantRelationshipReaderInterface;
use Spryker\Zed\MerchantRelationshipProductList\Business\Validator\MerchantRelationshipProductListValidator;
use Spryker\Zed\MerchantRelationshipProductList\Business\Validator\MerchantRelationshipProductListValidatorInterface;
use Spryker\Zed\MerchantRelationshipProductList\Dependency\Facade\MerchantRelationshipProductListToMerchantRelationshipFacadeInterface;
use Spryker\Zed\MerchantRelationshipProductList\Dependency\Facade\MerchantRelationshipProductListToProductListFacadeInterface;
use Spryker\Zed\MerchantRelationshipProductList\MerchantRelationshipProductListDependencyProvider;

/**
 * @method \Spryker\Zed\MerchantRelationshipProductList\MerchantRelationshipProductListConfig getConfig()
 * @method \Spryker\Zed\MerchantRelationshipProductList\Persistence\MerchantRelationshipProductListRepositoryInterface getRepository()
 * @method \Spryker\Zed\MerchantRelationshipProductList\Persistence\MerchantRelationshipProductListEntityManagerInterface getEntityManager()
 */
class MerchantRelationshipProductListBusinessFactory extends AbstractBusinessFactory
{
    public function createProductListReader(): ProductListReaderInterface
    {
        return new ProductListReader($this->getRepository());
    }

    public function createCustomerExpander(): CustomerExpanderInterface
    {
        return new CustomerExpander($this->createProductListReader());
    }

    public function createProductListWriter(): ProductListWriterInterface
    {
        return new ProductListWriter(
            $this->getRepository(),
            $this->getEntityManager(),
            $this->getProductListFacade(),
        );
    }

    public function createMerchantRelationshipReader(): MerchantRelationshipReaderInterface
    {
        return new MerchantRelationshipReader(
            $this->getRepository(),
            $this->getMerchantRelationshipFacade(),
        );
    }

    public function createProductListDeleteChecker(): ProductListDeleteCheckerInterface
    {
        return new ProductListDeleteChecker(
            $this->createMerchantRelationshipReader(),
        );
    }

    public function createMerchantRelationshipProductListValidator(): MerchantRelationshipProductListValidatorInterface
    {
        return new MerchantRelationshipProductListValidator($this->getRepository());
    }

    public function createMerchantRelationshipProductListExpander(): MerchantRelationshipProductListExpanderInterface
    {
        return new MerchantRelationshipProductListExpander($this->getRepository());
    }

    public function getProductListFacade(): MerchantRelationshipProductListToProductListFacadeInterface
    {
        return $this->getProvidedDependency(MerchantRelationshipProductListDependencyProvider::FACADE_PRODUCT_LIST);
    }

    public function getMerchantRelationshipFacade(): MerchantRelationshipProductListToMerchantRelationshipFacadeInterface
    {
        return $this->getProvidedDependency(MerchantRelationshipProductListDependencyProvider::FACADE_MERCHANT_RELATIONSHIP);
    }
}

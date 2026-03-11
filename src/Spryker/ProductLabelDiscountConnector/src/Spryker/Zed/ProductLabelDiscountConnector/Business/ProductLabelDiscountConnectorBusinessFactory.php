<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductLabelDiscountConnector\Business;

use Spryker\Zed\Kernel\Business\AbstractBusinessFactory;
use Spryker\Zed\ProductLabelDiscountConnector\Business\Collector\ProductLabelCollector;
use Spryker\Zed\ProductLabelDiscountConnector\Business\Collector\ProductLabelCollectorInterface;
use Spryker\Zed\ProductLabelDiscountConnector\Business\DecisionRule\ProductLabelDecisionRule;
use Spryker\Zed\ProductLabelDiscountConnector\Business\DecisionRule\ProductLabelDecisionRuleInterface;
use Spryker\Zed\ProductLabelDiscountConnector\Business\DecisionRule\ProductLabelListDecisionRule;
use Spryker\Zed\ProductLabelDiscountConnector\Business\Label\LabelProvider;
use Spryker\Zed\ProductLabelDiscountConnector\Business\Label\LabelProviderInterface;
use Spryker\Zed\ProductLabelDiscountConnector\Dependency\Facade\ProductLabelDiscountConnectorToDiscountInterface;
use Spryker\Zed\ProductLabelDiscountConnector\Dependency\Facade\ProductLabelDiscountConnectorToProductLabelFacadeInterface;
use Spryker\Zed\ProductLabelDiscountConnector\Dependency\QueryContainer\ProductLabelDiscountConnectorToProductLabelInterface;
use Spryker\Zed\ProductLabelDiscountConnector\ProductLabelDiscountConnectorDependencyProvider;

/**
 * @method \Spryker\Zed\ProductLabelDiscountConnector\ProductLabelDiscountConnectorConfig getConfig()
 */
class ProductLabelDiscountConnectorBusinessFactory extends AbstractBusinessFactory
{
    public function createLabelProvider(): LabelProviderInterface
    {
        return new LabelProvider($this->getProductLabelFacade());
    }

    public function createProductLabelDecisionRule(): ProductLabelDecisionRuleInterface
    {
        return new ProductLabelDecisionRule($this->getDiscountFacade(), $this->getProductLabelQueryContainer());
    }

    public function createProductLabelListDecisionRule(): ProductLabelDecisionRuleInterface
    {
        return new ProductLabelListDecisionRule(
            $this->getProductLabelFacade(),
            $this->getDiscountFacade(),
        );
    }

    public function createProductLabelCollector(): ProductLabelCollectorInterface
    {
        return new ProductLabelCollector($this->createProductLabelDecisionRule());
    }

    public function createProductLabelListCollector(): ProductLabelCollectorInterface
    {
        return new ProductLabelCollector($this->createProductLabelListDecisionRule());
    }

    public function getProductLabelFacade(): ProductLabelDiscountConnectorToProductLabelFacadeInterface
    {
        return $this->getProvidedDependency(ProductLabelDiscountConnectorDependencyProvider::FACADE_PRODUCT_LABEL);
    }

    public function getDiscountFacade(): ProductLabelDiscountConnectorToDiscountInterface
    {
        return $this->getProvidedDependency(ProductLabelDiscountConnectorDependencyProvider::FACADE_DISCOUNT);
    }

    public function getProductLabelQueryContainer(): ProductLabelDiscountConnectorToProductLabelInterface
    {
        return $this->getProvidedDependency(ProductLabelDiscountConnectorDependencyProvider::QUERY_CONTAINER_PRODUCT_LABEL);
    }
}

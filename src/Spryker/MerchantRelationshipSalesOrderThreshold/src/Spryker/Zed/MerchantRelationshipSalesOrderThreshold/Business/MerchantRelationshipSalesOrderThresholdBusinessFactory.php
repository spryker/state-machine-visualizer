<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\MerchantRelationshipSalesOrderThreshold\Business;

use Spryker\Zed\Kernel\Business\AbstractBusinessFactory;
use Spryker\Zed\MerchantRelationshipSalesOrderThreshold\Business\MerchantRelationshipThreshold\MerchantRelationshipSalesOrderThresholdDeleter;
use Spryker\Zed\MerchantRelationshipSalesOrderThreshold\Business\MerchantRelationshipThreshold\MerchantRelationshipSalesOrderThresholdDeleterInterface;
use Spryker\Zed\MerchantRelationshipSalesOrderThreshold\Business\MerchantRelationshipThreshold\MerchantRelationshipSalesOrderThresholdMapper;
use Spryker\Zed\MerchantRelationshipSalesOrderThreshold\Business\MerchantRelationshipThreshold\MerchantRelationshipSalesOrderThresholdMapperInterface;
use Spryker\Zed\MerchantRelationshipSalesOrderThreshold\Business\MerchantRelationshipThreshold\MerchantRelationshipThresholdReader;
use Spryker\Zed\MerchantRelationshipSalesOrderThreshold\Business\MerchantRelationshipThreshold\MerchantRelationshipThresholdReaderInterface;
use Spryker\Zed\MerchantRelationshipSalesOrderThreshold\Business\MerchantRelationshipThreshold\MerchantRelationshipThresholdWriter;
use Spryker\Zed\MerchantRelationshipSalesOrderThreshold\Business\MerchantRelationshipThreshold\MerchantRelationshipThresholdWriterInterface;
use Spryker\Zed\MerchantRelationshipSalesOrderThreshold\Business\Translation\MerchantRelationshipSalesOrderThresholdGlossaryKeyGenerator;
use Spryker\Zed\MerchantRelationshipSalesOrderThreshold\Business\Translation\MerchantRelationshipSalesOrderThresholdGlossaryKeyGeneratorInterface;
use Spryker\Zed\MerchantRelationshipSalesOrderThreshold\Business\Translation\MerchantRelationshipSalesOrderThresholdTranslationReader;
use Spryker\Zed\MerchantRelationshipSalesOrderThreshold\Business\Translation\MerchantRelationshipSalesOrderThresholdTranslationReaderInterface;
use Spryker\Zed\MerchantRelationshipSalesOrderThreshold\Business\Translation\MerchantRelationshipSalesOrderThresholdTranslationWriter;
use Spryker\Zed\MerchantRelationshipSalesOrderThreshold\Business\Translation\MerchantRelationshipSalesOrderThresholdTranslationWriterInterface;
use Spryker\Zed\MerchantRelationshipSalesOrderThreshold\Dependency\Facade\MerchantRelationshipSalesOrderThresholdToGlossaryFacadeInterface;
use Spryker\Zed\MerchantRelationshipSalesOrderThreshold\Dependency\Facade\MerchantRelationshipSalesOrderThresholdToSalesOrderThresholdFacadeInterface;
use Spryker\Zed\MerchantRelationshipSalesOrderThreshold\Dependency\Facade\MerchantRelationshipSalesOrderThresholdToStoreFacadeInterface;
use Spryker\Zed\MerchantRelationshipSalesOrderThreshold\MerchantRelationshipSalesOrderThresholdDependencyProvider;

/**
 * @method \Spryker\Zed\MerchantRelationshipSalesOrderThreshold\Persistence\MerchantRelationshipSalesOrderThresholdEntityManagerInterface getEntityManager()
 * @method \Spryker\Zed\MerchantRelationshipSalesOrderThreshold\Persistence\MerchantRelationshipSalesOrderThresholdRepositoryInterface getRepository()
 * @method \Spryker\Zed\MerchantRelationshipSalesOrderThreshold\MerchantRelationshipSalesOrderThresholdConfig getConfig()
 */
class MerchantRelationshipSalesOrderThresholdBusinessFactory extends AbstractBusinessFactory
{
    public function getSalesOrderThresholdFacade(): MerchantRelationshipSalesOrderThresholdToSalesOrderThresholdFacadeInterface
    {
        return $this->getProvidedDependency(MerchantRelationshipSalesOrderThresholdDependencyProvider::FACADE_SALES_ORDER_THRESHOLD);
    }

    public function getGlossaryFacade(): MerchantRelationshipSalesOrderThresholdToGlossaryFacadeInterface
    {
        return $this->getProvidedDependency(MerchantRelationshipSalesOrderThresholdDependencyProvider::FACADE_GLOSSARY);
    }

    public function getStoreFacade(): MerchantRelationshipSalesOrderThresholdToStoreFacadeInterface
    {
        return $this->getProvidedDependency(MerchantRelationshipSalesOrderThresholdDependencyProvider::FACADE_STORE);
    }

    public function createMerchantRelationshipThresholdReader(): MerchantRelationshipThresholdReaderInterface
    {
        return new MerchantRelationshipThresholdReader(
            $this->getRepository(),
            $this->createMerchantRelationshipSalesOrderThresholdTranslationReader(),
        );
    }

    public function createMerchantRelationshipThresholdWriter(): MerchantRelationshipThresholdWriterInterface
    {
        return new MerchantRelationshipThresholdWriter(
            $this->getSalesOrderThresholdFacade(),
            $this->getEntityManager(),
            $this->getRepository(),
            $this->createMerchantRelationshipSalesOrderThresholdGlossaryKeyGenerator(),
            $this->createMerchantRelationshipSalesOrderThresholdTranslationWriter(),
        );
    }

    public function createMerchantRelationshipSalesOrderThresholdDeleter(): MerchantRelationshipSalesOrderThresholdDeleterInterface
    {
        return new MerchantRelationshipSalesOrderThresholdDeleter(
            $this->getEntityManager(),
            $this->getRepository(),
            $this->createMerchantRelationshipSalesOrderThresholdTranslationWriter(),
            $this->createMerchantRelationshipSalesOrderThresholdMapper(),
        );
    }

    public function createMerchantRelationshipSalesOrderThresholdGlossaryKeyGenerator(): MerchantRelationshipSalesOrderThresholdGlossaryKeyGeneratorInterface
    {
        return new MerchantRelationshipSalesOrderThresholdGlossaryKeyGenerator();
    }

    public function createMerchantRelationshipSalesOrderThresholdTranslationReader(): MerchantRelationshipSalesOrderThresholdTranslationReaderInterface
    {
        return new MerchantRelationshipSalesOrderThresholdTranslationReader(
            $this->getGlossaryFacade(),
            $this->getStoreFacade(),
        );
    }

    public function createMerchantRelationshipSalesOrderThresholdTranslationWriter(): MerchantRelationshipSalesOrderThresholdTranslationWriterInterface
    {
        return new MerchantRelationshipSalesOrderThresholdTranslationWriter(
            $this->getGlossaryFacade(),
        );
    }

    public function createMerchantRelationshipSalesOrderThresholdMapper(): MerchantRelationshipSalesOrderThresholdMapperInterface
    {
        return new MerchantRelationshipSalesOrderThresholdMapper();
    }
}

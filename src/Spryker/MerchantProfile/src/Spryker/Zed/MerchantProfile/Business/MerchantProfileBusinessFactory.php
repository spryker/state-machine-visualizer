<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Spryker Marketplace License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\MerchantProfile\Business;

use Spryker\Zed\Kernel\Business\AbstractBusinessFactory;
use Spryker\Zed\MerchantProfile\Business\Expander\MerchantProfileMerchantExpander;
use Spryker\Zed\MerchantProfile\Business\Expander\MerchantProfileMerchantExpanderInterface;
use Spryker\Zed\MerchantProfile\Business\GlossaryKeyBuilder\MerchantProfileGlossaryKeyBuilder;
use Spryker\Zed\MerchantProfile\Business\GlossaryKeyBuilder\MerchantProfileGlossaryKeyBuilderInterface;
use Spryker\Zed\MerchantProfile\Business\MerchantDataOrder\MerchantDataOrderHydrate;
use Spryker\Zed\MerchantProfile\Business\MerchantProfile\MerchantProfileReader;
use Spryker\Zed\MerchantProfile\Business\MerchantProfile\MerchantProfileReaderInterface;
use Spryker\Zed\MerchantProfile\Business\MerchantProfile\MerchantProfileWriter;
use Spryker\Zed\MerchantProfile\Business\MerchantProfile\MerchantProfileWriterInterface;
use Spryker\Zed\MerchantProfile\Business\MerchantProfileAddress\MerchantProfileAddressWriter;
use Spryker\Zed\MerchantProfile\Business\MerchantProfileAddress\MerchantProfileAddressWriterInterface;
use Spryker\Zed\MerchantProfile\Business\MerchantProfileGlossary\MerchantProfileGlossaryWriter;
use Spryker\Zed\MerchantProfile\Business\MerchantProfileGlossary\MerchantProfileGlossaryWriterInterface;
use Spryker\Zed\MerchantProfile\Business\MerchantProfileQuote\MerchantProfileItemExpander;
use Spryker\Zed\MerchantProfile\Business\MerchantProfileQuote\MerchantProfileItemExpanderInterface;
use Spryker\Zed\MerchantProfile\Dependency\Facade\MerchantProfileToGlossaryFacadeInterface;
use Spryker\Zed\MerchantProfile\Dependency\Facade\MerchantProfileToLocaleFacadeInterface;
use Spryker\Zed\MerchantProfile\MerchantProfileDependencyProvider;

/**
 * @method \Spryker\Zed\MerchantProfile\Persistence\MerchantProfileRepositoryInterface getRepository()
 * @method \Spryker\Zed\MerchantProfile\Persistence\MerchantProfileEntityManagerInterface getEntityManager()
 * @method \Spryker\Zed\MerchantProfile\MerchantProfileConfig getConfig()
 */
class MerchantProfileBusinessFactory extends AbstractBusinessFactory
{
    public function createMerchantProfileWriter(): MerchantProfileWriterInterface
    {
        return new MerchantProfileWriter(
            $this->getEntityManager(),
            $this->createMerchantProfileGlossaryWriter(),
            $this->createMerchantProfileAddressWriter(),
        );
    }

    public function createMerchantProfileReader(): MerchantProfileReaderInterface
    {
        return new MerchantProfileReader(
            $this->getRepository(),
        );
    }

    public function createMerchantProfileGlossaryWriter(): MerchantProfileGlossaryWriterInterface
    {
        return new MerchantProfileGlossaryWriter(
            $this->getGlossaryFacade(),
            $this->getLocaleFacade(),
            $this->createMerchantProfileGlossaryKeyBuilder(),
        );
    }

    public function createMerchantProfileAddressWriter(): MerchantProfileAddressWriterInterface
    {
        return new MerchantProfileAddressWriter(
            $this->getEntityManager(),
        );
    }

    public function createMerchantProfileGlossaryKeyBuilder(): MerchantProfileGlossaryKeyBuilderInterface
    {
        return new MerchantProfileGlossaryKeyBuilder();
    }

    public function getGlossaryFacade(): MerchantProfileToGlossaryFacadeInterface
    {
        return $this->getProvidedDependency(MerchantProfileDependencyProvider::FACADE_GLOSSARY);
    }

    public function getLocaleFacade(): MerchantProfileToLocaleFacadeInterface
    {
        return $this->getProvidedDependency(MerchantProfileDependencyProvider::FACADE_LOCALE);
    }

    public function createMerchantDataOrderHydrate(): MerchantDataOrderHydrate
    {
        return new MerchantDataOrderHydrate($this->getRepository());
    }

    public function createMerchantProfileMerchantExpander(): MerchantProfileMerchantExpanderInterface
    {
        return new MerchantProfileMerchantExpander(
            $this->getRepository(),
            $this->getGlossaryFacade(),
            $this->getLocaleFacade(),
        );
    }

    public function createMerchantProfileItemExpander(): MerchantProfileItemExpanderInterface
    {
        return new MerchantProfileItemExpander($this->createMerchantProfileReader());
    }
}

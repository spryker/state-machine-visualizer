<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\MerchantCommission\Business;

use Spryker\Zed\Kernel\Business\AbstractBusinessFactory;
use Spryker\Zed\MerchantCommission\Business\Adder\MerchantCommissionAdder;
use Spryker\Zed\MerchantCommission\Business\Adder\MerchantCommissionAdderInterface;
use Spryker\Zed\MerchantCommission\Business\Calculator\FixedMerchantCommissionCalculatorType;
use Spryker\Zed\MerchantCommission\Business\Calculator\MerchantCommissionCalculator;
use Spryker\Zed\MerchantCommission\Business\Calculator\MerchantCommissionCalculatorInterface;
use Spryker\Zed\MerchantCommission\Business\Calculator\MerchantCommissionCalculatorTypeInterface;
use Spryker\Zed\MerchantCommission\Business\Calculator\MerchantCommissionItemCalculator;
use Spryker\Zed\MerchantCommission\Business\Calculator\MerchantCommissionItemCalculatorInterface;
use Spryker\Zed\MerchantCommission\Business\Calculator\PercentageMerchantCommissionCalculatorType;
use Spryker\Zed\MerchantCommission\Business\Collector\CommissionableItemCollector;
use Spryker\Zed\MerchantCommission\Business\Collector\CommissionableItemCollectorInterface;
use Spryker\Zed\MerchantCommission\Business\CollectorRule\CollectorRuleInterface;
use Spryker\Zed\MerchantCommission\Business\CollectorRule\ItemSkuCollectorRule;
use Spryker\Zed\MerchantCommission\Business\Creator\MerchantCommissionAmountCreator;
use Spryker\Zed\MerchantCommission\Business\Creator\MerchantCommissionAmountCreatorInterface;
use Spryker\Zed\MerchantCommission\Business\Creator\MerchantCommissionCreator;
use Spryker\Zed\MerchantCommission\Business\Creator\MerchantCommissionCreatorInterface;
use Spryker\Zed\MerchantCommission\Business\Creator\MerchantCommissionMerchantCreator;
use Spryker\Zed\MerchantCommission\Business\Creator\MerchantCommissionMerchantCreatorInterface;
use Spryker\Zed\MerchantCommission\Business\Creator\MerchantCommissionRelationCreator;
use Spryker\Zed\MerchantCommission\Business\Creator\MerchantCommissionRelationCreatorInterface;
use Spryker\Zed\MerchantCommission\Business\Creator\MerchantCommissionStoreCreator;
use Spryker\Zed\MerchantCommission\Business\Creator\MerchantCommissionStoreCreatorInterface;
use Spryker\Zed\MerchantCommission\Business\DecisionRule\DecisionRuleInterface;
use Spryker\Zed\MerchantCommission\Business\DecisionRule\PriceModeDecisionRule;
use Spryker\Zed\MerchantCommission\Business\Expander\MerchantCommissionAmountExpander;
use Spryker\Zed\MerchantCommission\Business\Expander\MerchantCommissionAmountExpanderInterface;
use Spryker\Zed\MerchantCommission\Business\Expander\MerchantCommissionExpander;
use Spryker\Zed\MerchantCommission\Business\Expander\MerchantCommissionExpanderInterface;
use Spryker\Zed\MerchantCommission\Business\Expander\MerchantCommissionMerchantRelationExpander;
use Spryker\Zed\MerchantCommission\Business\Expander\MerchantCommissionMerchantRelationExpanderInterface;
use Spryker\Zed\MerchantCommission\Business\Expander\MerchantCommissionRelationExpander;
use Spryker\Zed\MerchantCommission\Business\Expander\MerchantCommissionRelationExpanderInterface;
use Spryker\Zed\MerchantCommission\Business\Expander\MerchantCommissionStoreRelationExpander;
use Spryker\Zed\MerchantCommission\Business\Expander\MerchantCommissionStoreRelationExpanderInterface;
use Spryker\Zed\MerchantCommission\Business\Extractor\CurrencyDataExtractor;
use Spryker\Zed\MerchantCommission\Business\Extractor\CurrencyDataExtractorInterface;
use Spryker\Zed\MerchantCommission\Business\Extractor\ErrorExtractor;
use Spryker\Zed\MerchantCommission\Business\Extractor\ErrorExtractorInterface;
use Spryker\Zed\MerchantCommission\Business\Extractor\MerchantCommissionDataExtractor;
use Spryker\Zed\MerchantCommission\Business\Extractor\MerchantCommissionDataExtractorInterface;
use Spryker\Zed\MerchantCommission\Business\Extractor\MerchantCommissionGroupDataExtractor;
use Spryker\Zed\MerchantCommission\Business\Extractor\MerchantCommissionGroupDataExtractorInterface;
use Spryker\Zed\MerchantCommission\Business\Extractor\MerchantDataExtractor;
use Spryker\Zed\MerchantCommission\Business\Extractor\MerchantDataExtractorInterface;
use Spryker\Zed\MerchantCommission\Business\Extractor\StoreDataExtractor;
use Spryker\Zed\MerchantCommission\Business\Extractor\StoreDataExtractorInterface;
use Spryker\Zed\MerchantCommission\Business\Filter\MerchantCommissionFilter;
use Spryker\Zed\MerchantCommission\Business\Filter\MerchantCommissionFilterInterface;
use Spryker\Zed\MerchantCommission\Business\Formatter\MerchantCommissionAmountFormatter;
use Spryker\Zed\MerchantCommission\Business\Formatter\MerchantCommissionAmountFormatterInterface;
use Spryker\Zed\MerchantCommission\Business\Grouper\MerchantCommissionGrouper;
use Spryker\Zed\MerchantCommission\Business\Grouper\MerchantCommissionGrouperInterface;
use Spryker\Zed\MerchantCommission\Business\Importer\MerchantCommissionImporter;
use Spryker\Zed\MerchantCommission\Business\Importer\MerchantCommissionImporterInterface;
use Spryker\Zed\MerchantCommission\Business\Merger\MerchantCommissionMerger;
use Spryker\Zed\MerchantCommission\Business\Merger\MerchantCommissionMergerInterface;
use Spryker\Zed\MerchantCommission\Business\Reader\CurrencyReader;
use Spryker\Zed\MerchantCommission\Business\Reader\CurrencyReaderInterface;
use Spryker\Zed\MerchantCommission\Business\Reader\MerchantCommissionAmountReader;
use Spryker\Zed\MerchantCommission\Business\Reader\MerchantCommissionAmountReaderInterface;
use Spryker\Zed\MerchantCommission\Business\Reader\MerchantCommissionGroupReader;
use Spryker\Zed\MerchantCommission\Business\Reader\MerchantCommissionGroupReaderInterface;
use Spryker\Zed\MerchantCommission\Business\Reader\MerchantCommissionReader;
use Spryker\Zed\MerchantCommission\Business\Reader\MerchantCommissionReaderInterface;
use Spryker\Zed\MerchantCommission\Business\Reader\MerchantReader;
use Spryker\Zed\MerchantCommission\Business\Reader\MerchantReaderInterface;
use Spryker\Zed\MerchantCommission\Business\Reader\StoreReader;
use Spryker\Zed\MerchantCommission\Business\Reader\StoreReaderInterface;
use Spryker\Zed\MerchantCommission\Business\Resolver\MerchantCommissionCalculatorPluginResolver;
use Spryker\Zed\MerchantCommission\Business\Resolver\MerchantCommissionCalculatorPluginResolverInterface;
use Spryker\Zed\MerchantCommission\Business\Sorter\MerchantCommissionSorter;
use Spryker\Zed\MerchantCommission\Business\Sorter\MerchantCommissionSorterInterface;
use Spryker\Zed\MerchantCommission\Business\Transformer\MerchantCommissionAmountTransformer;
use Spryker\Zed\MerchantCommission\Business\Transformer\MerchantCommissionAmountTransformerInterface;
use Spryker\Zed\MerchantCommission\Business\Updater\MerchantCommissionAmountUpdater;
use Spryker\Zed\MerchantCommission\Business\Updater\MerchantCommissionAmountUpdaterInterface;
use Spryker\Zed\MerchantCommission\Business\Updater\MerchantCommissionMerchantUpdater;
use Spryker\Zed\MerchantCommission\Business\Updater\MerchantCommissionMerchantUpdaterInterface;
use Spryker\Zed\MerchantCommission\Business\Updater\MerchantCommissionRelationUpdater;
use Spryker\Zed\MerchantCommission\Business\Updater\MerchantCommissionRelationUpdaterInterface;
use Spryker\Zed\MerchantCommission\Business\Updater\MerchantCommissionStoreUpdater;
use Spryker\Zed\MerchantCommission\Business\Updater\MerchantCommissionStoreUpdaterInterface;
use Spryker\Zed\MerchantCommission\Business\Updater\MerchantCommissionUpdater;
use Spryker\Zed\MerchantCommission\Business\Updater\MerchantCommissionUpdaterInterface;
use Spryker\Zed\MerchantCommission\Business\Validator\MerchantCommissionImportValidator;
use Spryker\Zed\MerchantCommission\Business\Validator\MerchantCommissionImportValidatorInterface;
use Spryker\Zed\MerchantCommission\Business\Validator\MerchantCommissionValidator;
use Spryker\Zed\MerchantCommission\Business\Validator\MerchantCommissionValidatorInterface;
use Spryker\Zed\MerchantCommission\Business\Validator\Rule\MerchantCommission\CalculatorTypePluginExistsMerchantCommissionValidatorRule;
use Spryker\Zed\MerchantCommission\Business\Validator\Rule\MerchantCommission\CurrencyExistsMerchantCommissionValidatorRule;
use Spryker\Zed\MerchantCommission\Business\Validator\Rule\MerchantCommission\DescriptionLengthMerchantCommissionValidatorRule;
use Spryker\Zed\MerchantCommission\Business\Validator\Rule\MerchantCommission\ItemConditionQueryStringMerchantCommissionValidatorRule;
use Spryker\Zed\MerchantCommission\Business\Validator\Rule\MerchantCommission\KeyExistsMerchantCommissionValidatorRule;
use Spryker\Zed\MerchantCommission\Business\Validator\Rule\MerchantCommission\KeyLengthMerchantCommissionValidatorRule;
use Spryker\Zed\MerchantCommission\Business\Validator\Rule\MerchantCommission\KeyUniqueMerchantCommissionValidatorRule;
use Spryker\Zed\MerchantCommission\Business\Validator\Rule\MerchantCommission\MerchantCommissionExistsMerchantCommissionValidatorRule;
use Spryker\Zed\MerchantCommission\Business\Validator\Rule\MerchantCommission\MerchantCommissionGroupExistsMerchantCommissionValidatorRule;
use Spryker\Zed\MerchantCommission\Business\Validator\Rule\MerchantCommission\MerchantCommissionGroupKeyExistsMerchantCommissionValidatorRule;
use Spryker\Zed\MerchantCommission\Business\Validator\Rule\MerchantCommission\MerchantCommissionValidatorRuleInterface;
use Spryker\Zed\MerchantCommission\Business\Validator\Rule\MerchantCommission\MerchantExistsMerchantCommissionValidatorRule;
use Spryker\Zed\MerchantCommission\Business\Validator\Rule\MerchantCommission\NameLengthMerchantCommissionValidatorRule;
use Spryker\Zed\MerchantCommission\Business\Validator\Rule\MerchantCommission\OrderConditionQueryStringMerchantCommissionValidatorRule;
use Spryker\Zed\MerchantCommission\Business\Validator\Rule\MerchantCommission\PriorityRangeMerchantCommissionValidatorRule;
use Spryker\Zed\MerchantCommission\Business\Validator\Rule\MerchantCommission\StoreExistsMerchantCommissionValidatorRule;
use Spryker\Zed\MerchantCommission\Business\Validator\Rule\MerchantCommission\ValidFromDateTimeMerchantCommissionValidatorRule;
use Spryker\Zed\MerchantCommission\Business\Validator\Rule\MerchantCommission\ValidityPeriodMerchantCommissionValidatorRule;
use Spryker\Zed\MerchantCommission\Business\Validator\Rule\MerchantCommission\ValidToDateTimeMerchantCommissionValidatorRule;
use Spryker\Zed\MerchantCommission\Business\Validator\Util\ErrorAdder;
use Spryker\Zed\MerchantCommission\Business\Validator\Util\ErrorAdderInterface;
use Spryker\Zed\MerchantCommission\Dependency\Facade\MerchantCommissionToCurrencyFacadeInterface;
use Spryker\Zed\MerchantCommission\Dependency\Facade\MerchantCommissionToMerchantFacadeInterface;
use Spryker\Zed\MerchantCommission\Dependency\Facade\MerchantCommissionToRuleEngineFacadeInterface;
use Spryker\Zed\MerchantCommission\Dependency\Facade\MerchantCommissionToStoreFacadeInterface;
use Spryker\Zed\MerchantCommission\MerchantCommissionDependencyProvider;

/**
 * @method \Spryker\Zed\MerchantCommission\MerchantCommissionConfig getConfig()
 * @method \Spryker\Zed\MerchantCommission\Persistence\MerchantCommissionEntityManagerInterface getEntityManager()
 * @method \Spryker\Zed\MerchantCommission\Persistence\MerchantCommissionRepositoryInterface getRepository()
 */
class MerchantCommissionBusinessFactory extends AbstractBusinessFactory
{
    public function createMerchantCommissionCalculator(): MerchantCommissionCalculatorInterface
    {
        return new MerchantCommissionCalculator(
            $this->createMerchantCommissionReader(),
            $this->createMerchantCommissionFilter(),
            $this->createMerchantCommissionItemCalculator(),
            $this->getConfig(),
        );
    }

    public function createMerchantCommissionItemCalculator(): MerchantCommissionItemCalculatorInterface
    {
        return new MerchantCommissionItemCalculator(
            $this->createCommissionableItemCollector(),
            $this->createMerchantCommissionCalculatorPluginResolver(),
        );
    }

    public function createMerchantCommissionFilter(): MerchantCommissionFilterInterface
    {
        return new MerchantCommissionFilter(
            $this->getConfig(),
            $this->createMerchantDataExtractor(),
            $this->getRuleEngineFacade(),
        );
    }

    public function createCommissionableItemCollector(): CommissionableItemCollectorInterface
    {
        return new CommissionableItemCollector(
            $this->createMerchantCommissionSorter(),
            $this->createMerchantCommissionGrouper(),
            $this->getConfig(),
            $this->getRuleEngineFacade(),
            $this->createMerchantCommissionMerger(),
            $this->createMerchantCommissionAdder(),
        );
    }

    public function createMerchantCommissionReader(): MerchantCommissionReaderInterface
    {
        return new MerchantCommissionReader(
            $this->getRepository(),
            $this->createMerchantCommissionRelationExpander(),
        );
    }

    public function createMerchantCommissionCreator(): MerchantCommissionCreatorInterface
    {
        return new MerchantCommissionCreator(
            $this->createMerchantCommissionCreateValidator(),
            $this->createMerchantCommissionExpander(),
            $this->getEntityManager(),
            $this->createMerchantCommissionRelationCreator(),
            $this->createMerchantCommissionGrouper(),
        );
    }

    public function createMerchantCommissionRelationCreator(): MerchantCommissionRelationCreatorInterface
    {
        return new MerchantCommissionRelationCreator(
            $this->createMerchantCommissionAmountCreator(),
            $this->createMerchantCommissionMerchantCreator(),
            $this->createMerchantCommissionStoreCreator(),
        );
    }

    public function createMerchantCommissionAmountCreator(): MerchantCommissionAmountCreatorInterface
    {
        return new MerchantCommissionAmountCreator(
            $this->createMerchantCommissionAmountExpander(),
            $this->getEntityManager(),
        );
    }

    public function createMerchantCommissionMerchantCreator(): MerchantCommissionMerchantCreatorInterface
    {
        return new MerchantCommissionMerchantCreator(
            $this->createMerchantReader(),
            $this->getEntityManager(),
            $this->createMerchantDataExtractor(),
        );
    }

    public function createMerchantCommissionStoreCreator(): MerchantCommissionStoreCreatorInterface
    {
        return new MerchantCommissionStoreCreator(
            $this->createStoreReader(),
            $this->getEntityManager(),
            $this->createStoreDataExtractor(),
        );
    }

    public function createMerchantCommissionUpdater(): MerchantCommissionUpdaterInterface
    {
        return new MerchantCommissionUpdater(
            $this->createMerchantCommissionUpdateValidator(),
            $this->createMerchantCommissionExpander(),
            $this->getEntityManager(),
            $this->createMerchantCommissionRelationUpdater(),
            $this->createMerchantCommissionGrouper(),
        );
    }

    public function createMerchantCommissionRelationUpdater(): MerchantCommissionRelationUpdaterInterface
    {
        return new MerchantCommissionRelationUpdater(
            $this->createMerchantCommissionAmountUpdater(),
            $this->createMerchantCommissionMerchantUpdater(),
            $this->createMerchantCommissionStoreUpdater(),
        );
    }

    public function createMerchantCommissionAmountUpdater(): MerchantCommissionAmountUpdaterInterface
    {
        return new MerchantCommissionAmountUpdater(
            $this->createMerchantCommissionAmountExpander(),
            $this->createMerchantCommissionAmountReader(),
            $this->getEntityManager(),
        );
    }

    public function createMerchantCommissionStoreUpdater(): MerchantCommissionStoreUpdaterInterface
    {
        return new MerchantCommissionStoreUpdater(
            $this->createStoreReader(),
            $this->getRepository(),
            $this->getEntityManager(),
            $this->createStoreDataExtractor(),
        );
    }

    public function createMerchantCommissionMerchantUpdater(): MerchantCommissionMerchantUpdaterInterface
    {
        return new MerchantCommissionMerchantUpdater(
            $this->createMerchantReader(),
            $this->getRepository(),
            $this->getEntityManager(),
            $this->createMerchantDataExtractor(),
        );
    }

    public function createMerchantCommissionImporter(): MerchantCommissionImporterInterface
    {
        return new MerchantCommissionImporter(
            $this->createMerchantCommissionGrouper(),
            $this->createMerchantCommissionImportValidator(),
            $this->createMerchantCommissionCreator(),
            $this->createMerchantCommissionUpdater(),
        );
    }

    public function createMerchantCommissionRelationExpander(): MerchantCommissionRelationExpanderInterface
    {
        return new MerchantCommissionRelationExpander(
            $this->createMerchantCommissionExpander(),
            $this->createMerchantCommissionStoreRelationExpander(),
            $this->createMerchantCommissionMerchantRelationExpander(),
        );
    }

    public function createMerchantCommissionExpander(): MerchantCommissionExpanderInterface
    {
        return new MerchantCommissionExpander(
            $this->createMerchantCommissionAmountReader(),
            $this->createMerchantCommissionGroupReader(),
            $this->createMerchantCommissionDataExtractor(),
            $this->createMerchantCommissionGroupDataExtractor(),
        );
    }

    public function createMerchantCommissionAmountExpander(): MerchantCommissionAmountExpanderInterface
    {
        return new MerchantCommissionAmountExpander(
            $this->createCurrencyReader(),
            $this->createCurrencyDataExtractor(),
        );
    }

    public function createMerchantCommissionMerchantRelationExpander(): MerchantCommissionMerchantRelationExpanderInterface
    {
        return new MerchantCommissionMerchantRelationExpander($this->createMerchantReader());
    }

    public function createMerchantCommissionStoreRelationExpander(): MerchantCommissionStoreRelationExpanderInterface
    {
        return new MerchantCommissionStoreRelationExpander($this->createStoreReader());
    }

    public function createMerchantCommissionImportValidator(): MerchantCommissionImportValidatorInterface
    {
        return new MerchantCommissionImportValidator(
            $this->createMerchantCommissionImportCreateValidator(),
            $this->createMerchantCommissionImportUpdateValidator(),
        );
    }

    public function createMerchantCommissionCreateValidator(): MerchantCommissionValidatorInterface
    {
        return new MerchantCommissionValidator(
            $this->createErrorExtractor(),
            $this->getMerchantCommissionCreateValidationRules(),
        );
    }

    public function createMerchantCommissionUpdateValidator(): MerchantCommissionValidatorInterface
    {
        return new MerchantCommissionValidator(
            $this->createErrorExtractor(),
            $this->getMerchantCommissionUpdateValidationRules(),
        );
    }

    public function createMerchantCommissionImportCreateValidator(): MerchantCommissionValidatorInterface
    {
        return new MerchantCommissionValidator(
            $this->createErrorExtractor(),
            $this->getMerchantCommissionImportCreateValidationRules(),
        );
    }

    public function createMerchantCommissionImportUpdateValidator(): MerchantCommissionValidatorInterface
    {
        return new MerchantCommissionValidator(
            $this->createErrorExtractor(),
            $this->getMerchantCommissionImportUpdateValidationRules(),
        );
    }

    /**
     * @return list<\Spryker\Zed\MerchantCommission\Business\Validator\Rule\MerchantCommission\MerchantCommissionValidatorRuleInterface>
     */
    public function getMerchantCommissionCreateValidationRules(): array
    {
        return [
            $this->createCurrencyExistsMerchantCommissionValidatorRule(),
            $this->createDescriptionLengthMerchantCommissionValidatorRule(),
            $this->createKeyExistsMerchantCommissionValidatorRule(),
            $this->createKeyLengthMerchantCommissionValidatorRule(),
            $this->createKeyUniqueMerchantCommissionValidatorRule(),
            $this->createMerchantCommissionGroupExistsMerchantCommissionValidatorRule(),
            $this->createMerchantExistsMerchantCommissionValidatorRule(),
            $this->createNameLengthMerchantCommissionValidatorRule(),
            $this->createPriorityRangeMerchantCommissionValidatorRule(),
            $this->createStoreExistsMerchantCommissionValidatorRule(),
            $this->createValidFromDateTimeMerchantCommissionValidatorRule(),
            $this->createValidToDateTimeMerchantCommissionValidatorRule(),
            $this->createValidityPeriodMerchantCommissionValidatorRule(),
            $this->createCalculatorTypePluginExistsMerchantCommissionValidatorRule(),
            $this->createOrderConditionQueryStringMerchantCommissionValidatorRule(),
            $this->createItemConditionQueryStringMerchantCommissionValidatorRule(),
        ];
    }

    /**
     * @return list<\Spryker\Zed\MerchantCommission\Business\Validator\Rule\MerchantCommission\MerchantCommissionValidatorRuleInterface>
     */
    public function getMerchantCommissionUpdateValidationRules(): array
    {
        return [
            $this->createMerchantCommissionExistsMerchantCommissionValidatorRule(),
            $this->createCurrencyExistsMerchantCommissionValidatorRule(),
            $this->createDescriptionLengthMerchantCommissionValidatorRule(),
            $this->createMerchantCommissionGroupExistsMerchantCommissionValidatorRule(),
            $this->createMerchantExistsMerchantCommissionValidatorRule(),
            $this->createNameLengthMerchantCommissionValidatorRule(),
            $this->createPriorityRangeMerchantCommissionValidatorRule(),
            $this->createStoreExistsMerchantCommissionValidatorRule(),
            $this->createValidFromDateTimeMerchantCommissionValidatorRule(),
            $this->createValidToDateTimeMerchantCommissionValidatorRule(),
            $this->createValidityPeriodMerchantCommissionValidatorRule(),
            $this->createCalculatorTypePluginExistsMerchantCommissionValidatorRule(),
            $this->createOrderConditionQueryStringMerchantCommissionValidatorRule(),
            $this->createItemConditionQueryStringMerchantCommissionValidatorRule(),
        ];
    }

    /**
     * @return list<\Spryker\Zed\MerchantCommission\Business\Validator\Rule\MerchantCommission\MerchantCommissionValidatorRuleInterface>
     */
    public function getMerchantCommissionImportCreateValidationRules(): array
    {
        return [
            $this->createCurrencyExistsMerchantCommissionValidatorRule(),
            $this->createDescriptionLengthMerchantCommissionValidatorRule(),
            $this->createKeyLengthMerchantCommissionValidatorRule(),
            $this->createKeyUniqueMerchantCommissionValidatorRule(),
            $this->createMerchantCommissionGroupKeyExistsMerchantCommissionValidatorRule(),
            $this->createMerchantExistsMerchantCommissionValidatorRule(),
            $this->createNameLengthMerchantCommissionValidatorRule(),
            $this->createPriorityRangeMerchantCommissionValidatorRule(),
            $this->createStoreExistsMerchantCommissionValidatorRule(),
            $this->createValidFromDateTimeMerchantCommissionValidatorRule(),
            $this->createValidToDateTimeMerchantCommissionValidatorRule(),
            $this->createValidityPeriodMerchantCommissionValidatorRule(),
            $this->createCalculatorTypePluginExistsMerchantCommissionValidatorRule(),
            $this->createOrderConditionQueryStringMerchantCommissionValidatorRule(),
            $this->createItemConditionQueryStringMerchantCommissionValidatorRule(),
        ];
    }

    /**
     * @return list<\Spryker\Zed\MerchantCommission\Business\Validator\Rule\MerchantCommission\MerchantCommissionValidatorRuleInterface>
     */
    public function getMerchantCommissionImportUpdateValidationRules(): array
    {
        return [
            $this->createCurrencyExistsMerchantCommissionValidatorRule(),
            $this->createDescriptionLengthMerchantCommissionValidatorRule(),
            $this->createMerchantCommissionGroupKeyExistsMerchantCommissionValidatorRule(),
            $this->createMerchantExistsMerchantCommissionValidatorRule(),
            $this->createNameLengthMerchantCommissionValidatorRule(),
            $this->createPriorityRangeMerchantCommissionValidatorRule(),
            $this->createStoreExistsMerchantCommissionValidatorRule(),
            $this->createValidFromDateTimeMerchantCommissionValidatorRule(),
            $this->createValidToDateTimeMerchantCommissionValidatorRule(),
            $this->createValidityPeriodMerchantCommissionValidatorRule(),
            $this->createCalculatorTypePluginExistsMerchantCommissionValidatorRule(),
            $this->createOrderConditionQueryStringMerchantCommissionValidatorRule(),
            $this->createItemConditionQueryStringMerchantCommissionValidatorRule(),
        ];
    }

    public function createCurrencyExistsMerchantCommissionValidatorRule(): MerchantCommissionValidatorRuleInterface
    {
        return new CurrencyExistsMerchantCommissionValidatorRule(
            $this->createCurrencyReader(),
            $this->createCurrencyDataExtractor(),
            $this->createErrorAdder(),
        );
    }

    public function createDescriptionLengthMerchantCommissionValidatorRule(): MerchantCommissionValidatorRuleInterface
    {
        return new DescriptionLengthMerchantCommissionValidatorRule($this->createErrorAdder());
    }

    public function createKeyExistsMerchantCommissionValidatorRule(): MerchantCommissionValidatorRuleInterface
    {
        return new KeyExistsMerchantCommissionValidatorRule(
            $this->getRepository(),
            $this->createMerchantCommissionDataExtractor(),
            $this->createErrorAdder(),
        );
    }

    public function createKeyLengthMerchantCommissionValidatorRule(): MerchantCommissionValidatorRuleInterface
    {
        return new KeyLengthMerchantCommissionValidatorRule($this->createErrorAdder());
    }

    public function createKeyUniqueMerchantCommissionValidatorRule(): MerchantCommissionValidatorRuleInterface
    {
        return new KeyUniqueMerchantCommissionValidatorRule($this->createErrorAdder());
    }

    public function createMerchantCommissionGroupExistsMerchantCommissionValidatorRule(): MerchantCommissionValidatorRuleInterface
    {
        return new MerchantCommissionGroupExistsMerchantCommissionValidatorRule(
            $this->createMerchantCommissionGroupReader(),
            $this->createMerchantCommissionGroupDataExtractor(),
            $this->createErrorAdder(),
        );
    }

    public function createMerchantCommissionGroupKeyExistsMerchantCommissionValidatorRule(): MerchantCommissionValidatorRuleInterface
    {
        return new MerchantCommissionGroupKeyExistsMerchantCommissionValidatorRule(
            $this->createMerchantCommissionGroupReader(),
            $this->createMerchantCommissionGroupDataExtractor(),
            $this->createErrorAdder(),
        );
    }

    public function createMerchantExistsMerchantCommissionValidatorRule(): MerchantCommissionValidatorRuleInterface
    {
        return new MerchantExistsMerchantCommissionValidatorRule(
            $this->createMerchantReader(),
            $this->createMerchantDataExtractor(),
            $this->createErrorAdder(),
        );
    }

    public function createNameLengthMerchantCommissionValidatorRule(): MerchantCommissionValidatorRuleInterface
    {
        return new NameLengthMerchantCommissionValidatorRule($this->createErrorAdder());
    }

    public function createPriorityRangeMerchantCommissionValidatorRule(): MerchantCommissionValidatorRuleInterface
    {
        return new PriorityRangeMerchantCommissionValidatorRule($this->createErrorAdder());
    }

    public function createStoreExistsMerchantCommissionValidatorRule(): MerchantCommissionValidatorRuleInterface
    {
        return new StoreExistsMerchantCommissionValidatorRule(
            $this->createStoreReader(),
            $this->createStoreDataExtractor(),
            $this->createErrorAdder(),
        );
    }

    public function createValidFromDateTimeMerchantCommissionValidatorRule(): MerchantCommissionValidatorRuleInterface
    {
        return new ValidFromDateTimeMerchantCommissionValidatorRule($this->createErrorAdder());
    }

    public function createValidityPeriodMerchantCommissionValidatorRule(): MerchantCommissionValidatorRuleInterface
    {
        return new ValidityPeriodMerchantCommissionValidatorRule($this->createErrorAdder());
    }

    public function createValidToDateTimeMerchantCommissionValidatorRule(): MerchantCommissionValidatorRuleInterface
    {
        return new ValidToDateTimeMerchantCommissionValidatorRule($this->createErrorAdder());
    }

    public function createMerchantCommissionExistsMerchantCommissionValidatorRule(): MerchantCommissionValidatorRuleInterface
    {
        return new MerchantCommissionExistsMerchantCommissionValidatorRule(
            $this->getRepository(),
            $this->createMerchantCommissionDataExtractor(),
            $this->createErrorAdder(),
        );
    }

    public function createCalculatorTypePluginExistsMerchantCommissionValidatorRule(): MerchantCommissionValidatorRuleInterface
    {
        return new CalculatorTypePluginExistsMerchantCommissionValidatorRule(
            $this->createErrorAdder(),
            $this->getMerchantCommissionCalculatorPlugins(),
        );
    }

    public function createOrderConditionQueryStringMerchantCommissionValidatorRule(): MerchantCommissionValidatorRuleInterface
    {
        return new OrderConditionQueryStringMerchantCommissionValidatorRule(
            $this->getConfig(),
            $this->getRuleEngineFacade(),
        );
    }

    public function createItemConditionQueryStringMerchantCommissionValidatorRule(): MerchantCommissionValidatorRuleInterface
    {
        return new ItemConditionQueryStringMerchantCommissionValidatorRule(
            $this->getConfig(),
            $this->getRuleEngineFacade(),
        );
    }

    public function createFixedMerchantCommissionCalculatorType(): MerchantCommissionCalculatorTypeInterface
    {
        return new FixedMerchantCommissionCalculatorType($this->getConfig());
    }

    public function createPercentageMerchantCommissionCalculatorType(): MerchantCommissionCalculatorTypeInterface
    {
        return new PercentageMerchantCommissionCalculatorType($this->getConfig());
    }

    public function createItemSkuCollectorRule(): CollectorRuleInterface
    {
        return new ItemSkuCollectorRule($this->getRuleEngineFacade());
    }

    public function createPriceModeDecisionRule(): DecisionRuleInterface
    {
        return new PriceModeDecisionRule($this->getRuleEngineFacade());
    }

    public function createMerchantCommissionAmountReader(): MerchantCommissionAmountReaderInterface
    {
        return new MerchantCommissionAmountReader($this->getRepository());
    }

    public function createMerchantCommissionGroupReader(): MerchantCommissionGroupReaderInterface
    {
        return new MerchantCommissionGroupReader($this->getRepository());
    }

    public function createMerchantReader(): MerchantReaderInterface
    {
        return new MerchantReader($this->getMerchantFacade());
    }

    public function createStoreReader(): StoreReaderInterface
    {
        return new StoreReader($this->getStoreFacade());
    }

    public function createCurrencyReader(): CurrencyReaderInterface
    {
        return new CurrencyReader($this->getCurrencyFacade());
    }

    public function createMerchantCommissionAmountTransformer(): MerchantCommissionAmountTransformerInterface
    {
        return new MerchantCommissionAmountTransformer($this->createMerchantCommissionCalculatorPluginResolver());
    }

    public function createMerchantCommissionAmountFormatter(): MerchantCommissionAmountFormatterInterface
    {
        return new MerchantCommissionAmountFormatter($this->createMerchantCommissionCalculatorPluginResolver());
    }

    public function createMerchantCommissionCalculatorPluginResolver(): MerchantCommissionCalculatorPluginResolverInterface
    {
        return new MerchantCommissionCalculatorPluginResolver($this->getMerchantCommissionCalculatorPlugins());
    }

    public function createMerchantCommissionSorter(): MerchantCommissionSorterInterface
    {
        return new MerchantCommissionSorter();
    }

    public function createMerchantCommissionGrouper(): MerchantCommissionGrouperInterface
    {
        return new MerchantCommissionGrouper(
            $this->getRepository(),
            $this->createMerchantCommissionDataExtractor(),
            $this->createErrorExtractor(),
        );
    }

    public function createMerchantCommissionDataExtractor(): MerchantCommissionDataExtractorInterface
    {
        return new MerchantCommissionDataExtractor();
    }

    public function createMerchantCommissionGroupDataExtractor(): MerchantCommissionGroupDataExtractorInterface
    {
        return new MerchantCommissionGroupDataExtractor();
    }

    public function createMerchantDataExtractor(): MerchantDataExtractorInterface
    {
        return new MerchantDataExtractor();
    }

    public function createStoreDataExtractor(): StoreDataExtractorInterface
    {
        return new StoreDataExtractor();
    }

    public function createCurrencyDataExtractor(): CurrencyDataExtractorInterface
    {
        return new CurrencyDataExtractor();
    }

    public function createErrorExtractor(): ErrorExtractorInterface
    {
        return new ErrorExtractor();
    }

    public function createErrorAdder(): ErrorAdderInterface
    {
        return new ErrorAdder();
    }

    public function createMerchantCommissionMerger(): MerchantCommissionMergerInterface
    {
        return new MerchantCommissionMerger();
    }

    public function createMerchantCommissionAdder(): MerchantCommissionAdderInterface
    {
        return new MerchantCommissionAdder(
            $this->createMerchantDataExtractor(),
            $this->getConfig(),
        );
    }

    public function getMerchantFacade(): MerchantCommissionToMerchantFacadeInterface
    {
        return $this->getProvidedDependency(MerchantCommissionDependencyProvider::FACADE_MERCHANT);
    }

    public function getStoreFacade(): MerchantCommissionToStoreFacadeInterface
    {
        return $this->getProvidedDependency(MerchantCommissionDependencyProvider::FACADE_STORE);
    }

    public function getCurrencyFacade(): MerchantCommissionToCurrencyFacadeInterface
    {
        return $this->getProvidedDependency(MerchantCommissionDependencyProvider::FACADE_CURRENCY);
    }

    public function getRuleEngineFacade(): MerchantCommissionToRuleEngineFacadeInterface
    {
        return $this->getProvidedDependency(MerchantCommissionDependencyProvider::FACADE_RULE_ENGINE);
    }

    /**
     * @return list<\Spryker\Zed\MerchantCommissionExtension\Communication\Dependency\Plugin\MerchantCommissionCalculatorPluginInterface>
     */
    public function getMerchantCommissionCalculatorPlugins(): array
    {
        return $this->getProvidedDependency(MerchantCommissionDependencyProvider::PLUGINS_MERCHANT_COMMISSION_CALCULATOR);
    }
}

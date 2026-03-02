<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\MerchantCommission;

use ArrayObject;
use Codeception\Actor;
use Generated\Shared\DataBuilder\MerchantCommissionBuilder;
use Generated\Shared\Transfer\MerchantCommissionAmountTransfer;
use Generated\Shared\Transfer\MerchantCommissionCalculationRequestItemTransfer;
use Generated\Shared\Transfer\MerchantCommissionCalculationRequestTransfer;
use Generated\Shared\Transfer\MerchantCommissionGroupTransfer;
use Generated\Shared\Transfer\MerchantCommissionTransfer;
use Generated\Shared\Transfer\MerchantTransfer;
use Generated\Shared\Transfer\RuleEngineClauseTransfer;
use Generated\Shared\Transfer\StoreRelationTransfer;
use Generated\Shared\Transfer\StoreTransfer;
use Orm\Zed\MerchantCommission\Persistence\Base\SpyMerchantCommissionMerchantQuery;
use Orm\Zed\MerchantCommission\Persistence\SpyMerchantCommission;
use Orm\Zed\MerchantCommission\Persistence\SpyMerchantCommissionAmount;
use Orm\Zed\MerchantCommission\Persistence\SpyMerchantCommissionAmountQuery;
use Orm\Zed\MerchantCommission\Persistence\SpyMerchantCommissionQuery;
use Orm\Zed\MerchantCommission\Persistence\SpyMerchantCommissionStoreQuery;
use Spryker\Shared\Kernel\Transfer\TransferInterface;
use Spryker\Zed\Kernel\Communication\AbstractPlugin;
use Spryker\Zed\MerchantCommission\Communication\Plugin\RuleEngine\MerchantCommissionItemCollectorRuleSpecificationProviderPlugin;
use Spryker\Zed\MerchantCommission\Communication\Plugin\RuleEngine\MerchantCommissionOrderDecisionRuleSpecificationProviderPlugin;
use Spryker\Zed\MerchantCommissionExtension\Communication\Dependency\Plugin\MerchantCommissionCalculatorPluginInterface;
use Spryker\Zed\RuleEngineExtension\Communication\Dependency\Plugin\CollectorRulePluginInterface;
use Spryker\Zed\RuleEngineExtension\Communication\Dependency\Plugin\DecisionRulePluginInterface;

/**
 * Inherited Methods
 *
 * @method void wantTo($text)
 * @method void wantToTest($text)
 * @method void execute($callable)
 * @method void expectTo($prediction)
 * @method void expect($prediction)
 * @method void amGoingTo($argumentation)
 * @method void am($role)
 * @method void lookForwardTo($achieveValue)
 * @method void comment($description)
 * @method void pause($vars = [])
 * @method \Spryker\Zed\MerchantCommission\Business\MerchantCommissionFacadeInterface getFacade(?string $moduleName = NULL)
 *
 * @SuppressWarnings(PHPMD)
 */
class MerchantCommissionBusinessTester extends Actor
{
    use _generated\MerchantCommissionBusinessTesterActions;

    /**
     * @uses \Spryker\Zed\MerchantCommission\MerchantCommissionDependencyProvider::PLUGINS_MERCHANT_COMMISSION_CALCULATOR
     *
     * @var string
     */
    protected const PLUGINS_MERCHANT_COMMISSION_CALCULATOR = 'PLUGINS_MERCHANT_COMMISSION_CALCULATOR';

    /**
     * @uses \Spryker\Zed\MerchantCommission\MerchantCommissionDependencyProvider::PLUGINS_RULE_ENGINE_COLLECTOR_RULE
     *
     * @var string
     */
    public const PLUGINS_RULE_ENGINE_COLLECTOR_RULE = 'PLUGINS_RULE_ENGINE_COLLECTOR_RULE';

    /**
     * @uses \Spryker\Zed\MerchantCommission\MerchantCommissionDependencyProvider::PLUGINS_RULE_ENGINE_DECISION_RULE
     *
     * @var string
     */
    public const PLUGINS_RULE_ENGINE_DECISION_RULE = 'PLUGINS_RULE_ENGINE_DECISION_RULE';

    /**
     * @uses \Spryker\Zed\RuleEngine\RuleEngineDependencyProvider::PLUGINS_RULE_SPECIFICATION_PROVIDER
     *
     * @var string
     */
    public const PLUGINS_RULE_SPECIFICATION_PROVIDER = 'PLUGINS_RULE_SPECIFICATION_PROVIDER';

    /**
     * @var string
     */
    protected const TEST_CALCULATOR_PLUGIN_TYPE = 'test-calculator-type-fixed';

    /**
     * @param array<string, mixed> $seedData
     *
     * @return \Generated\Shared\Transfer\MerchantCommissionTransfer
     */
    public function createMerchantCommission(array $seedData = []): MerchantCommissionTransfer
    {
        if (!isset($seedData[MerchantCommissionTransfer::MERCHANT_COMMISSION_GROUP])) {
            $merchantCommissionGroupTransfer = $this->haveMerchantCommissionGroup();
            $seedData[MerchantCommissionTransfer::MERCHANT_COMMISSION_GROUP] = $merchantCommissionGroupTransfer;
        }

        if (!isset($seedData[MerchantCommissionTransfer::STORE_RELATION])) {
            $storeTransfer = $this->haveStore();
            $seedData[MerchantCommissionTransfer::STORE_RELATION] = (new StoreRelationTransfer())->addStores($storeTransfer);
        }

        if (!isset($seedData[MerchantCommissionTransfer::MERCHANTS])) {
            $merchantTransfer = $this->haveMerchant();
            $seedData[MerchantCommissionTransfer::MERCHANTS] = [$merchantTransfer->toArray()];
        }

        if (!isset($seedData[MerchantCommissionTransfer::CALCULATOR_TYPE_PLUGIN])) {
            $seedData[MerchantCommissionTransfer::CALCULATOR_TYPE_PLUGIN] = static::TEST_CALCULATOR_PLUGIN_TYPE;
        }

        return $this->haveMerchantCommission($seedData);
    }

    public function createMerchantCommissionTransfer(): MerchantCommissionTransfer
    {
        $storeTransfer = $this->haveStore();
        $merchantCommissionGroupTransfer = $this->haveMerchantCommissionGroup();

        return (new MerchantCommissionBuilder([
            MerchantCommissionTransfer::CALCULATOR_TYPE_PLUGIN => static::TEST_CALCULATOR_PLUGIN_TYPE,
            MerchantCommissionTransfer::MERCHANT_COMMISSION_GROUP => [
                MerchantCommissionGroupTransfer::UUID => $merchantCommissionGroupTransfer->getUuidOrFail(),
            ],
            MerchantCommissionTransfer::STORE_RELATION => [
                StoreRelationTransfer::STORES => [
                    [StoreTransfer::NAME => $storeTransfer->getNameOrFail()],
                ],
            ],
        ]))->build();
    }

    /**
     * @param array<string, mixed> $seedData
     *
     * @return \Generated\Shared\Transfer\MerchantCommissionTransfer
     */
    public function createMerchantCommissionForImport(array $seedData = []): MerchantCommissionTransfer
    {
        if (!isset($seedData[MerchantCommissionTransfer::MERCHANT_COMMISSION_GROUP])) {
            $merchantCommissionGroupTransfer = $this->haveMerchantCommissionGroup();
            $seedData[MerchantCommissionTransfer::MERCHANT_COMMISSION_GROUP] = $merchantCommissionGroupTransfer;
        }

        if (!isset($seedData[MerchantCommissionTransfer::STORE_RELATION])) {
            $storeTransfer = $this->haveStore();
            $seedData[MerchantCommissionTransfer::STORE_RELATION] = (new StoreRelationTransfer())->addStores($storeTransfer);
        }

        if (!isset($seedData[MerchantCommissionTransfer::MERCHANTS])) {
            $merchantTransfer = $this->haveMerchant();
            $seedData[MerchantCommissionTransfer::MERCHANTS] = [$merchantTransfer->toArray()];
        }

        $merchantCommissionData = $this->haveMerchantCommission($seedData)->toArray();
        unset($merchantCommissionData[MerchantCommissionTransfer::ID_MERCHANT_COMMISSION]);
        unset($merchantCommissionData[MerchantCommissionTransfer::UUID]);

        return (new MerchantCommissionTransfer())->fromArray($merchantCommissionData, true);
    }

    public function createMerchantCommissionTransferForImport(): MerchantCommissionTransfer
    {
        $storeTransfer = $this->haveStore();
        $merchantCommissionGroupTransfer = $this->haveMerchantCommissionGroup();

        return (new MerchantCommissionBuilder([
            MerchantCommissionTransfer::MERCHANT_COMMISSION_GROUP => [
                MerchantCommissionGroupTransfer::KEY => $merchantCommissionGroupTransfer->getKeyOrFail(),
            ],
            MerchantCommissionTransfer::STORE_RELATION => [
                StoreRelationTransfer::STORES => [
                    [StoreTransfer::NAME => $storeTransfer->getNameOrFail()],
                ],
            ],
        ]))->build();
    }

    public function getMerchantCommissionEntity(int $idMerchantCommission): SpyMerchantCommission
    {
        return $this->getMerchantCommissionQuery()
            ->findOneByIdMerchantCommission($idMerchantCommission);
    }

    public function findMerchantCommissionAmountEntity(int $idMerchantCommission, int $idCurrency): ?SpyMerchantCommissionAmount
    {
        return $this->getMerchantCommissionAmountQuery()
            ->filterByFkMerchantCommission($idMerchantCommission)
            ->filterByFkCurrency($idCurrency)
            ->findOne();
    }

    public function storeRelationTransferHasStore(StoreRelationTransfer $storeRelationTransfer, StoreTransfer $expectedStoreTransfer): bool
    {
        foreach ($storeRelationTransfer->getStores() as $storeTransfer) {
            if ($storeTransfer->getIdStoreOrFail() === $expectedStoreTransfer->getIdStoreOrFail()) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param \ArrayObject<array-key, \Generated\Shared\Transfer\MerchantTransfer> $merchantTransfers
     * @param \Generated\Shared\Transfer\MerchantTransfer $expectedMerchantTransfer
     *
     * @return bool
     */
    public function merchantCollectionHasMerchant(ArrayObject $merchantTransfers, MerchantTransfer $expectedMerchantTransfer): bool
    {
        foreach ($merchantTransfers as $merchantTransfer) {
            if ($merchantTransfer->getIdMerchantOrFail() === $expectedMerchantTransfer->getIdMerchantOrFail()) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param \ArrayObject<array-key, \Generated\Shared\Transfer\MerchantCommissionAmountTransfer> $merchantCommissionAmountTransfers
     * @param \Generated\Shared\Transfer\MerchantCommissionAmountTransfer $expectedMerchantCommissionAmountTransfer
     *
     * @return bool
     */
    public function merchantCommissionAmountCollectionHasMerchantCommissionAmount(
        ArrayObject $merchantCommissionAmountTransfers,
        MerchantCommissionAmountTransfer $expectedMerchantCommissionAmountTransfer
    ): bool {
        foreach ($merchantCommissionAmountTransfers as $merchantCommissionAmountTransfer) {
            if ($merchantCommissionAmountTransfer->getIdMerchantCommissionAmountOrFail() === $expectedMerchantCommissionAmountTransfer->getIdMerchantCommissionAmountOrFail()) {
                return true;
            }
        }

        return false;
    }

    public function merchantCommissionStoreRelationExists(int $idMerchantCommission, int $idStore): bool
    {
        return $this->getMerchantCommissionStoreQuery()
            ->filterByFkMerchantCommission($idMerchantCommission)
            ->filterByFkStore($idStore)
            ->exists();
    }

    public function merchantCommissionMerchantRelationExists(int $idMerchantCommission, int $idMerchant): bool
    {
        return $this->getMerchantCommissionMerchantQuery()
            ->filterByFkMerchantCommission($idMerchantCommission)
            ->filterByFkMerchant($idMerchant)
            ->exists();
    }

    /**
     * @param \ArrayObject<array-key, \Generated\Shared\Transfer\ErrorTransfer> $errorTransfers
     * @param string $expectedMessage
     *
     * @return void
     */
    public function assertValidationErrorsContainSingleMessageEqualTo(ArrayObject $errorTransfers, string $expectedMessage): void
    {
        $this->assertCount(1, $errorTransfers);
        $this->assertSame($expectedMessage, $errorTransfers->getIterator()->current()->getMessage());
    }

    public function ensureMerchantCommissionDatabaseIsEmpty(): void
    {
        $this->ensureDatabaseTableIsEmpty($this->getMerchantCommissionQuery());
    }

    public function addTestCalculatorPluginToDependencies(int $calculatedAmount = 100, ?string $calculatorPluginType = null): void
    {
        $this->setDependency(static::PLUGINS_MERCHANT_COMMISSION_CALCULATOR, [
            $this->getMerchantCommissionCalculatorPlugin($calculatedAmount, $calculatorPluginType ?? static::TEST_CALCULATOR_PLUGIN_TYPE),
        ]);
    }

    public function addOrderDecisionRulePluginToDependencies(): void
    {
        $this->setDependency(static::PLUGINS_RULE_SPECIFICATION_PROVIDER, [
            new MerchantCommissionOrderDecisionRuleSpecificationProviderPlugin(),
        ]);
        $this->setDependency(static::PLUGINS_RULE_ENGINE_DECISION_RULE, [$this->getOrderDecisionRulePlugin()]);
    }

    public function addOrderItemCollectorRulePluginToDependencies(): void
    {
        $this->setDependency(static::PLUGINS_RULE_SPECIFICATION_PROVIDER, [
            new MerchantCommissionItemCollectorRuleSpecificationProviderPlugin(),
        ]);
        $this->setDependency(static::PLUGINS_RULE_ENGINE_COLLECTOR_RULE, [$this->getOrderItemCollectorRulePlugin()]);
    }

    protected function getMerchantCommissionCalculatorPlugin(int $calculatedAmount, string $calculatorPluginType): MerchantCommissionCalculatorPluginInterface
    {
        return new class ($calculatedAmount, $calculatorPluginType) extends AbstractPlugin implements MerchantCommissionCalculatorPluginInterface
        {
            /**
             * @var int
             */
            protected int $calculatedAmount;

            /**
             * @var string
             */
            protected string $calculatorPluginType;

            public function __construct(int $calculatedAmount, string $calculatorPluginType)
            {
                $this->calculatedAmount = $calculatedAmount;
                $this->calculatorPluginType = $calculatorPluginType;
            }

            public function getCalculatorType(): string
            {
                return $this->calculatorPluginType;
            }

            public function calculateMerchantCommission(
                MerchantCommissionTransfer $merchantCommissionTransfer,
                MerchantCommissionCalculationRequestItemTransfer $merchantCommissionCalculationRequestItemTransfer,
                MerchantCommissionCalculationRequestTransfer $merchantCommissionCalculationRequestTransfer
            ): int {
                return $this->calculatedAmount;
            }

            public function transformAmountForPersistence(float $merchantCommissionAmount): int
            {
                return (int)$merchantCommissionAmount;
            }

            public function transformAmountFromPersistence(int $merchantCommissionAmount): float
            {
                return (float)$merchantCommissionAmount;
            }

            public function formatMerchantCommissionAmount(int $merchantCommissionAmount, ?string $currencyIsoCode = null): string
            {
                return (string)$merchantCommissionAmount;
            }
        };
    }

    protected function getOrderDecisionRulePlugin(): DecisionRulePluginInterface
    {
        return new class extends AbstractPlugin implements DecisionRulePluginInterface
        {
            public function isSatisfiedBy(TransferInterface $satisfyingTransfer, RuleEngineClauseTransfer $ruleEngineClauseTransfer): bool
            {
                return true;
            }

            public function getFieldName(): string
            {
                return 'test-order-field';
            }

            /**
             * @return list<string>
             */
            public function acceptedDataTypes(): array
            {
                return ['string'];
            }
        };
    }

    protected function getOrderItemCollectorRulePlugin(): CollectorRulePluginInterface
    {
        return new class extends AbstractPlugin implements CollectorRulePluginInterface
        {
            /**
             * @param \Spryker\Shared\Kernel\Transfer\TransferInterface $collectableTransfer
             * @param \Generated\Shared\Transfer\RuleEngineClauseTransfer $ruleEngineClauseTransfer
             *
             * @return list<\Spryker\Shared\Kernel\Transfer\TransferInterface>
             */
            public function collect(TransferInterface $collectableTransfer, RuleEngineClauseTransfer $ruleEngineClauseTransfer): array
            {
                return [];
            }

            public function getFieldName(): string
            {
                return 'test-order-item-field';
            }

            /**
             * @return list<string>
             */
            public function acceptedDataTypes(): array
            {
                return ['string'];
            }
        };
    }

    protected function getMerchantCommissionQuery(): SpyMerchantCommissionQuery
    {
        return SpyMerchantCommissionQuery::create();
    }

    protected function getMerchantCommissionAmountQuery(): SpyMerchantCommissionAmountQuery
    {
        return SpyMerchantCommissionAmountQuery::create();
    }

    protected function getMerchantCommissionStoreQuery(): SpyMerchantCommissionStoreQuery
    {
        return SpyMerchantCommissionStoreQuery::create();
    }

    protected function getMerchantCommissionMerchantQuery(): SpyMerchantCommissionMerchantQuery
    {
        return SpyMerchantCommissionMerchantQuery::create();
    }
}

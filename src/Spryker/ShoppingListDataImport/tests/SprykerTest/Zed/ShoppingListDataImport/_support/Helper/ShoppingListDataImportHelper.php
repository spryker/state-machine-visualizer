<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerTest\Zed\ShoppingListDataImport\Helper;

use Codeception\Module;
use Orm\Zed\ShoppingList\Persistence\SpyShoppingListCompanyBusinessUnitQuery;
use Orm\Zed\ShoppingList\Persistence\SpyShoppingListCompanyUserQuery;
use Orm\Zed\ShoppingList\Persistence\SpyShoppingListItemQuery;
use Orm\Zed\ShoppingList\Persistence\SpyShoppingListQuery;
use Propel\Runtime\ActiveQuery\ModelCriteria;
use Propel\Runtime\Map\RelationMap;

class ShoppingListDataImportHelper extends Module
{
    /**
     * @deprecated Use TableRelationsCleanupHelper::ensureDatabaseTableIsEmpty() instead.
     *
     * @see \SprykerTest\Shared\Testify\Helper\TableRelationsCleanupHelper::ensureDatabaseTableIsEmpty()
     *
     * @return void
     */
    public function ensureShoppingListDatabaseTableIsEmpty(): void
    {
        $this->cleanTableRelations($this->getShoppingListQuery());
    }

    public function assertShoppingListDatabaseTablesContainsData(): void
    {
        $shoppingListQuery = $this->getShoppingListQuery();
        $this->assertTrue($shoppingListQuery->count() > 0, 'Expected at least one entry in the database table but database table is empty.');
    }

    public function ensureShoppingListItemDatabaseTableIsEmpty(): void
    {
        $this->getShoppingListItemQuery()->deleteAll();
    }

    public function assertShoppingListItemDatabaseTablesContainsData(): void
    {
        $shoppingListItemQuery = $this->getShoppingListItemQuery();
        $this->assertTrue($shoppingListItemQuery->count() > 0, 'Expected at least one entry in the database table but database table is empty.');
    }

    public function ensureShoppingListCompanyUserDatabaseTableIsEmpty(): void
    {
        $this->getShoppingListCompanyUserQuery()->deleteAll();
    }

    public function assertShoppingListCompanyUserDatabaseTablesContainsData(): void
    {
        $shoppingListCompanyUserQuery = $this->getShoppingListCompanyUserQuery();
        $this->assertTrue($shoppingListCompanyUserQuery->count() > 0, 'Expected at least one entry in the database table but database table is empty.');
    }

    /**
     * @deprecated Use TableRelationsCleanupHelper::ensureDatabaseTableIsEmpty() instead.
     *
     * @see \SprykerTest\Shared\Testify\Helper\TableRelationsCleanupHelper::ensureDatabaseTableIsEmpty()
     *
     * @return void
     */
    public function ensureShoppingListCompanyBusinessUnitDatabaseTableIsEmpty(): void
    {
        $this->cleanTableRelations($this->getShoppingListCompanyBusinessUnitQuery());
    }

    public function assertShoppingListCompanyBusinessUnitDatabaseTablesContainsData(): void
    {
        $shoppingListQuery = $this->getShoppingListQuery();
        $this->assertTrue($shoppingListQuery->count() > 0, 'Expected at least one entry in the database table but database table is empty.');
    }

    protected function getShoppingListQuery(): SpyShoppingListQuery
    {
        return SpyShoppingListQuery::create();
    }

    protected function getShoppingListItemQuery(): SpyShoppingListItemQuery
    {
        return SpyShoppingListItemQuery::create();
    }

    protected function getShoppingListCompanyUserQuery(): SpyShoppingListCompanyUserQuery
    {
        return SpyShoppingListCompanyUserQuery::create();
    }

    protected function getShoppingListCompanyBusinessUnitQuery(): SpyShoppingListCompanyBusinessUnitQuery
    {
        return SpyShoppingListCompanyBusinessUnitQuery::create();
    }

    /**
     * @deprecated Use TableRelationsCleanupHelper::ensureDatabaseTableIsEmpty() instead.
     *
     * @see \SprykerTest\Shared\Testify\Helper\TableRelationsCleanupHelper::ensureDatabaseTableIsEmpty()
     *
     * @param \Propel\Runtime\ActiveQuery\ModelCriteria $query
     * @param array $processedEntities
     *
     * @return void
     */
    protected function cleanTableRelations(ModelCriteria $query, array $processedEntities = []): void
    {
        $relations = $query->getTableMap()->getRelations();

        foreach ($relations as $relationMap) {
            $relationType = $relationMap->getType();
            $fullyQualifiedQueryModel = $relationMap->getLocalTable()->getClassname() . 'Query';
            if ($relationType === RelationMap::ONE_TO_MANY && !in_array($fullyQualifiedQueryModel, $processedEntities)) {
                $processedEntities[] = $fullyQualifiedQueryModel;
                $fullyQualifiedQueryModelObject = $fullyQualifiedQueryModel::create();
                $this->cleanTableRelations($fullyQualifiedQueryModelObject, $processedEntities);
            }
        }

        $query->deleteAll();
    }
}

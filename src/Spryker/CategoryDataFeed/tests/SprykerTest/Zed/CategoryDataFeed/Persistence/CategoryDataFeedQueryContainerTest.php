<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\CategoryDataFeed\Persistence;

use Codeception\Test\Unit;
use Generated\Shared\Transfer\CategoryDataFeedTransfer;
use Orm\Zed\Category\Persistence\SpyCategoryQuery;
use Orm\Zed\Locale\Persistence\SpyLocaleQuery;
use Spryker\Zed\CategoryDataFeed\Persistence\CategoryDataFeedQueryContainer;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group CategoryDataFeed
 * @group Persistence
 * @group CategoryDataFeedQueryContainerTest
 * Add your own group annotations below this line
 */
class CategoryDataFeedQueryContainerTest extends Unit
{
    /**
     * @var \Spryker\Zed\CategoryDataFeed\Persistence\CategoryDataFeedQueryContainer
     */
    protected $categoryDataFeedQueryContainer;

    /**
     * @var \Generated\Shared\Transfer\CategoryDataFeedTransfer
     */
    protected $categoryDataFeedTransfer;

    /**
     * @var int
     */
    protected $idLocale;

    public function setUp(): void
    {
        parent::setUp();

        $this->categoryDataFeedQueryContainer = $this->createCategoryDataFeedQueryContainer();
        $this->categoryDataFeedTransfer = $this->createCategoryDataFeedTransfer();
        $this->idLocale = $this->getIdLocale();
    }

    public function testGetCategoryDataFeedQuery(): void
    {
        $query = $this->categoryDataFeedQueryContainer
            ->queryCategoryDataFeed($this->categoryDataFeedTransfer);

        $expectedJoinedTables = $this->getDefaultJoinedTables();
        $joinedTables = $this->getJoinedTablesNames($query);

        $this->assertInstanceOf(SpyCategoryQuery::class, $query);
        $this->assertEquals($expectedJoinedTables, $joinedTables);
    }

    public function testGetCategoryDataFeedQueryWithJoinedProducts(): void
    {
        $this->categoryDataFeedTransfer->setJoinAbstractProduct(true);
        $query = $this->categoryDataFeedQueryContainer
            ->queryCategoryDataFeed($this->categoryDataFeedTransfer);

        $expectedJoinedTables = array_merge(
            $this->getDefaultJoinedTables(),
            $this->getProductJoinedTables(),
        );
        $joinedTables = $this->getJoinedTablesNames($query);
        $expectedJoinedTables = $this->getSortedExpectedJoinedTables($expectedJoinedTables);

        $this->assertInstanceOf(SpyCategoryQuery::class, $query);
        $this->assertEquals($expectedJoinedTables, $joinedTables);
    }

    public function testGetCategoryDataFeedQueryWithJoinedProductsAndLocaleFilter(): void
    {
        $this->categoryDataFeedTransfer->setJoinAbstractProduct(true);
        $this->categoryDataFeedTransfer->setIdLocale($this->getIdLocale());
        $query = $this->categoryDataFeedQueryContainer
            ->queryCategoryDataFeed($this->categoryDataFeedTransfer);

        $this->assertInstanceOf(SpyCategoryQuery::class, $query);
        $this->assertEquals($this->getParamsForLocaleFilter(), $query->getParams());
    }

    protected function createCategoryDataFeedQueryContainer(): CategoryDataFeedQueryContainer
    {
        $categoryDataFeedQueryContainer = new CategoryDataFeedQueryContainer();

        return $categoryDataFeedQueryContainer;
    }

    protected function createCategoryDataFeedTransfer(): CategoryDataFeedTransfer
    {
        $categoryDataFeedTransfer = new CategoryDataFeedTransfer();

        return $categoryDataFeedTransfer;
    }

    protected function getIdLocale(): int
    {
        $locale = SpyLocaleQuery::create()
            ->filterByLocaleName('de_DE')
            ->findOne();

        return $locale->getIdLocale();
    }

    protected function getJoinedTablesNames(SpyCategoryQuery $query): array
    {
        $tablesNames = [];
        $joins = $query->getJoins();

        foreach ($joins as $join) {
            $tablesNames[] = $join->getRightTableName();
        }
        asort($tablesNames);
        $tablesNames = array_values($tablesNames);

        return $tablesNames;
    }

    protected function getSortedExpectedJoinedTables(array $tablesArray): array
    {
        asort($tablesArray);
        $tablesArray = array_values($tablesArray);

        return $tablesArray;
    }

    protected function getDefaultJoinedTables(): array
    {
        return [
            'spy_category_attribute',
            'spy_category_node',
        ];
    }

    protected function getProductJoinedTables(): array
    {
        return [
            'spy_product_abstract',
            'spy_product_abstract_localized_attributes',
            'spy_product_category',
        ];
    }

    protected function getParamsForLocaleFilter(): array
    {
        return [
            [
                'table' => 'spy_category_attribute',
                'column' => 'fk_locale',
                'value' => $this->idLocale,
            ],
        ];
    }
}

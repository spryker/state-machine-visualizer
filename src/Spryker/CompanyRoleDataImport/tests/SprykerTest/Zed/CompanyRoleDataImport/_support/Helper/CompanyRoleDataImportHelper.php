<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerTest\Zed\CompanyRoleDataImport\Helper;

use Codeception\Module;
use Orm\Zed\CompanyRole\Persistence\Map\SpyCompanyRoleTableMap;
use Orm\Zed\CompanyRole\Persistence\Map\SpyCompanyRoleToCompanyUserTableMap;
use Orm\Zed\CompanyRole\Persistence\Map\SpyCompanyRoleToPermissionTableMap;
use Orm\Zed\CompanyRole\Persistence\SpyCompanyRoleQuery;
use Orm\Zed\CompanyRole\Persistence\SpyCompanyRoleToCompanyUserQuery;
use Orm\Zed\CompanyRole\Persistence\SpyCompanyRoleToPermissionQuery;

class CompanyRoleDataImportHelper extends Module
{
    /**
     * @var string
     */
    protected const ERROR_MESSAGE_FOUND = 'Found at least one entry in the database table but database table `%s` was expected to be empty.';

    /**
     * @var string
     */
    protected const ERROR_MESSAGE_EXPECTED = 'Expected at least one entry in the database table `%s` but table is empty.';

    public function truncateCompanyRoles(): void
    {
        $this->getCompanyRoleQuery()
            ->deleteAll();
    }

    public function truncateCompanyToPermissionRoles(): void
    {
        $this->getCompanyRoleToPermissionQuery()
            ->deleteAll();
    }

    public function truncateCompanyToCompanyUserRoles(): void
    {
        $this->getCompanyRoleToCompanyUserQuery()
            ->deleteAll();
    }

    public function assertCompanyRoleTableIsEmtpy(): void
    {
        $this->assertFalse($this->getCompanyRoleQuery()->exists(), sprintf(static::ERROR_MESSAGE_FOUND, SpyCompanyRoleTableMap::TABLE_NAME));
    }

    public function assertCompanyRoleToPermissionTableIsEmtpy(): void
    {
        $this->assertFalse($this->getCompanyRoleToPermissionQuery()->exists(), sprintf(static::ERROR_MESSAGE_FOUND, SpyCompanyRoleToPermissionTableMap::TABLE_NAME));
    }

    public function assertCompanyRoleToCompanyUserTableIsEmtpy(): void
    {
        $this->assertFalse($this->getCompanyRoleToCompanyUserQuery()->exists(), sprintf(static::ERROR_MESSAGE_FOUND, SpyCompanyRoleToCompanyUserTableMap::TABLE_NAME));
    }

    public function assertCompanyRoleTableHasRecords(): void
    {
        $this->assertTrue($this->getCompanyRoleQuery()->exists(), sprintf(static::ERROR_MESSAGE_EXPECTED, SpyCompanyRoleTableMap::TABLE_NAME));
    }

    public function assertCompanyRoleToPermissionTableHasRecords(): void
    {
        $this->assertTrue($this->getCompanyRoleToPermissionQuery()->exists(), sprintf(static::ERROR_MESSAGE_EXPECTED, SpyCompanyRoleToPermissionTableMap::TABLE_NAME));
    }

    public function assertCompanyRoleToCompanyUserTableHasRecords(): void
    {
        $this->assertTrue($this->getCompanyRoleToCompanyUserQuery()->exists(), sprintf(static::ERROR_MESSAGE_EXPECTED, SpyCompanyRoleToCompanyUserTableMap::TABLE_NAME));
    }

    protected function getCompanyRoleQuery(): SpyCompanyRoleQuery
    {
        return SpyCompanyRoleQuery::create();
    }

    protected function getCompanyRoleToPermissionQuery(): SpyCompanyRoleToPermissionQuery
    {
        return SpyCompanyRoleToPermissionQuery::create();
    }

    protected function getCompanyRoleToCompanyUserQuery(): SpyCompanyRoleToCompanyUserQuery
    {
        return SpyCompanyRoleToCompanyUserQuery::create();
    }
}

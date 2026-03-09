<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerTest\Zed\MerchantDataImport\Helper;

use Codeception\Module;
use Orm\Zed\Merchant\Persistence\SpyMerchant;
use Orm\Zed\Merchant\Persistence\SpyMerchantQuery;
use Orm\Zed\Merchant\Persistence\SpyMerchantStoreQuery;
use SprykerTest\Shared\Testify\Helper\LocatorHelperTrait;

class MerchantDataImportHelper extends Module
{
    use LocatorHelperTrait;

    /**
     * @param array<string> $references
     *
     * @return void
     */
    public function assertDatabaseTableContainsData(array $references): void
    {
        $query = $this->getMerchantQuery()->filterByMerchantReference_In($references);
        $this->assertTrue($query->count() > 0, 'Expected at least one entry in the database table but database table is empty.');
    }

    public function assertMerchantStoreDatabaseTableContainsData(int $idMerchant): void
    {
        $query = $this->getMerchantStoreQuery()->filterByFkMerchant($idMerchant);
        $this->assertTrue($query->count() > 0, 'Expected at least one entry in the database table but database table is empty.');
    }

    protected function getMerchantQuery(): SpyMerchantQuery
    {
        return SpyMerchantQuery::create();
    }

    protected function getMerchantStoreQuery(): SpyMerchantStoreQuery
    {
        return SpyMerchantStoreQuery::create();
    }

    public function findMerchantByReference(string $reference): ?SpyMerchant
    {
        return $this->getMerchantQuery()
            ->filterByMerchantReference($reference)
            ->findOne();
    }
}

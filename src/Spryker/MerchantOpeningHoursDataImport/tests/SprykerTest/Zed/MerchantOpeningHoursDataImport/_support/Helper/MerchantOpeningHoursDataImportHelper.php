<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerTest\Zed\MerchantOpeningHoursDataImport\Helper;

use Codeception\Module;
use Orm\Zed\MerchantOpeningHours\Persistence\SpyMerchantOpeningHoursDateScheduleQuery;
use Orm\Zed\MerchantOpeningHours\Persistence\SpyMerchantOpeningHoursWeekdayScheduleQuery;

class MerchantOpeningHoursDataImportHelper extends Module
{
    public function assertMerchantOpeningHoursDateScheduleDatabaseTablesContainsData(): void
    {
        $merchantOpeningHoursDateScheduleQuery = $this->getMerchantOpeningHoursDateSchedulePropelQuery();

        $this->assertTrue(
            $merchantOpeningHoursDateScheduleQuery->find()->count() > 0,
            'Expected at least one entry in the database table but database table is empty.',
        );
    }

    public function assertMerchantOpeningHoursWeekdayScheduleDatabaseTablesContainsData(): void
    {
        $merchantOpeningHoursWeekdayScheduleQuery = $this->getMerchantOpeningHoursWeekdaySchedulePropelQuery();

        $this->assertTrue(
            $merchantOpeningHoursWeekdayScheduleQuery->count() > 0,
            'Expected at least one entry in the database table but database table is empty.',
        );
    }

    public function getMerchantOpeningHoursDateSchedulePropelQuery(): SpyMerchantOpeningHoursDateScheduleQuery
    {
        return SpyMerchantOpeningHoursDateScheduleQuery::create();
    }

    public function getMerchantOpeningHoursWeekdaySchedulePropelQuery(): SpyMerchantOpeningHoursWeekdayScheduleQuery
    {
        return SpyMerchantOpeningHoursWeekdayScheduleQuery::create();
    }
}

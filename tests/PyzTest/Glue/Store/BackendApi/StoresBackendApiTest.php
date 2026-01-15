<?php

/**
 * This file is part of the Spryker Suite.
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

declare(strict_types = 1);

namespace PyzTest\Glue\Store\BackendApi;

use Orm\Zed\Store\Persistence\SpyStoreQuery;
use PyzTest\Glue\Store\BackendApiTester;
use SprykerTest\ApiPlatform\Test\BackendApiTestCase;

/**
 * Auto-generated group annotations
 *
 * @group PyzTest
 * @group Glue
 * @group Store
 * @group BackendApi
 * @group StoresBackendApiTest
 * Add your own group annotations below this line
 */
class StoresBackendApiTest extends BackendApiTestCase
{
    protected BackendApiTester $tester;

    protected function _after(): void
    {
        parent::_after();

        $storeEntity = SpyStoreQuery::create()
            ->joinCurrencyStore()
            ->joinLocaleStore()
            ->joinSpyStoreContext()
            ->findOneByName('API_BACKEND_TEST_TEST_STORE');

        if (!$storeEntity) {
            return;
        }

        $storeEntity->getCurrencyStores()->delete();
        $storeEntity->getLocaleStores()->delete();
        $storeEntity->getSpyStoreContexts()->delete();

        $storeEntity->delete();
    }

    public function testGivenValidDataWhenCreatingStoreViaPostThenStoreIsCreatedSuccessfully(): void
    {
        // Arrange
        $storeData = [
            'name' => 'API_BACKEND_TEST_TEST_STORE',
            'defaultLocaleIsoCode' => 'de_DE',
            'availableLocaleIsoCodes' => ['de_DE'],
            'availableCurrencyIsoCodes' => ['EUR'],
            'defaultCurrencyIsoCode' => 'EUR',
            'applicationContextCollection' => [
                'applicationContexts' => [
                    [
                        'application' => null,
                        'timezone' => 'Europe/Berlin',
                    ],
                    [
                        'application' => 'GLUE_BACKEND',
                        'timezone' => 'Europe/Berlin',
                    ],
                ],
            ],
        ];

        // Act
        $this->createClient()->request('POST', '/stores', ['json' => $storeData]);

        // Assert
        $this->assertResponseIsSuccessful();
        $this->assertJsonContains(['name' => 'API_BACKEND_TEST_TEST_STORE']);
    }

    public function testGivenInvalidDataWhenCreatingStoreViaPostThenValidationErrorIsReturned(): void
    {
        // Arrange
        $invalidStoreData = ['timezone' => 'Europe/Berlin'];

        // Act
        $this->createClient()->request('POST', '/stores', ['json' => $invalidStoreData]);

        // Assert
        $this->assertResponseStatusCodeSame(422);
        $this->assertJsonContains(['@type' => 'ConstraintViolation']);
        $this->assertResponseHasViolations(['name', 'availableCurrencyIsoCodes', 'defaultCurrencyIsoCode', 'defaultLocaleIsoCode']);
    }
}

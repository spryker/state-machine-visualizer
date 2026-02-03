---
paths:
  - "src/*/*/tests/**/*.{php,yml,xml}"
  - "tests/PyzTest/**/*.{php,yml,xml}"
---

**Testing rule**
Codeception tests MUST follow Spryker conventions: expressive naming, AAA structure, entry point focus, fixtures for API tests, and helpers for reusable logic.

## Critical Instructions

**Test Naming**: Use `test` prefix with given/when/then pattern or outcome-focused names
**Structure**: Arrange/Act/Assert comments, max 3 lines per section
**Focus**: Test entry points (Facades, Controllers, Commands), verify outcomes not flows
**Setup**: Per-test only, never global setUp for whole class
**Data**: Use DataBuilders for transfers, tester helpers for entities
**API Tests**: Use Cest format, fixtures, OpenAPI validation, `@depends` annotation

## Test Naming

```php
// ✅ Good
testGivenValidQuoteWhenPlacingOrderThenOrderIsCreatedSuccessfully()
testCheckoutResponseContainsErrorIfCustomerAlreadyRegistered()
testCanWithCentAmountLessThanConfigurationReturnsTrue()

// ❌ Bad
testPlaceOrder(), testSuccess(), testValidateCustomerEmailFormat()
```

## Test Structure (Unit Tests)

```php
public function testCheckoutSuccessfully(): void
{
    // Arrange
    $productTransfer = $this->tester->haveProduct();
    $quoteTransfer = $this->buildQuoteWithProduct($productTransfer);

    // Act
    $result = $this->tester->getFacade()->placeOrder($quoteTransfer);

    // Assert
    $this->assertTrue($result->getIsSuccess());
}
```

Extract complex setup to helper methods when >3 lines needed.

## Data Builders & Helpers

```php
// Use builders for transfers
$quote = (new QuoteBuilder())
    ->withItem($itemBuilder)
    ->withCustomer()
    ->withTotals()
    ->build();

// Use tester helpers
$product = $this->tester->haveProduct();
$store = $this->tester->haveStore([StoreTransfer::NAME => 'DE']);
$this->tester->haveAvailabilityConcrete($sku, $store);

// Constants for test data
protected const string STORE_NAME_DE = 'DE';
```

## Setup & Teardown

```php
// ✅ Per-test setup
protected function setUp(): void
{
    parent::setUp();
    $this->tester->setDependency(Key::PLUGINS, [new Plugin()]);
}

// ❌ Never do this
public static function setUpBeforeClass(): void // DON'T
```

## Test Class Structure

```php
namespace SprykerTest\Zed\Checkout\Business;

use Codeception\Test\Unit;

/**
 * @group SprykerTest
 * @group Zed
 * @group Checkout
 * @group Business
 */
class CheckoutFacadeTest extends Unit
{
    protected CheckoutBusinessTester $tester;
}
```

## Codeception Configuration

**Location**: `tests/SprykerTest/[Layer]/[Module]/codeception.yml`

```yaml
namespace: SprykerTest\Zed\[Module]

paths:
    tests: .
    support: _support
    output: ../../../_output

coverage:
    enabled: true
    whitelist: { include: ['../../../../src/*'] }

suites:
    Business:
        path: Business
        actor: [Module]BusinessTester
        modules:
            enabled:
                - Asserts
                - \SprykerTest\Shared\Testify\Helper\Environment
                - \SprykerTest\Shared\Testify\Helper\ConfigHelper
                - \SprykerTest\Shared\Testify\Helper\LocatorHelper
                - \SprykerTest\Shared\Testify\Helper\DependencyHelper
                - \SprykerTest\Zed\Testify\Helper\Business\BusinessHelper
                - \SprykerTest\Shared\Propel\Helper\TransactionHelper
                - \SprykerTest\Zed\[Module]\Helper\[Module]Helper
```

## Creating Custom Helpers

**Location**: `tests/SprykerTest/[Layer]/[Module]/_support/Helper/[Module]Helper.php`

```php
namespace SprykerTest\Zed\[Module]\Helper;

use Codeception\Module;
use SprykerTest\Shared\Testify\Helper\LocatorHelperTrait;

class [Module]Helper extends Module
{
    use LocatorHelperTrait;

    public function have[Entity](array $seed = []): [Entity]Transfer
    {
        $transfer = (new [Entity]Builder($seed))->build();
        return $this->getLocator()->[module]()->facade()->create[Entity]($transfer);
    }

    public function assert[Entity]Exists(int $id): void
    {
        $entity = $this->getLocator()->[module]()->facade()->find[Entity]ById($id);
        $this->assertNotNull($entity, sprintf('[Entity] with ID %d should exist', $id));
    }
}
```

**After creating helper**:
1. Add to `codeception.yml` under `modules.enabled`
2. Run: `docker/sdk testing codecept build -c path/to/codeception.yml`
3. Use: `$this->tester->have[Entity]()`

## Glue API Tests (Cest Format)

**Structure**:
```
tests/PyzTest/Glue/[Module]/
├── codeception.yml
├── RestApi/
│   ├── [Module]RestApiCest.php
│   └── Fixtures/[Module]RestApiFixtures.php
└── _support/[Module]ApiTester.php
```

### Fixtures Class

```php
namespace PyzTest\Glue\Orders\RestApi\Fixtures;

use SprykerTest\Shared\Testify\Fixtures\{FixturesBuilderInterface, FixturesContainerInterface};

class OrdersRestApiFixtures implements FixturesBuilderInterface, FixturesContainerInterface
{
    protected CustomerTransfer $customerWithOrders;
    protected SaveOrderTransfer $saveOrderTransfer;

    public function getCustomerWithOrders(): CustomerTransfer { return $this->customerWithOrders; }
    public function getSaveOrderTransfer(): SaveOrderTransfer { return $this->saveOrderTransfer; }

    public function buildFixtures(OrdersApiTester $I): FixturesContainerInterface
    {
        $this->customerWithOrders = $I->haveCustomer([/* ... */]);
        $quote = (new QuoteBuilder())->withItem()->withCustomer()->build();
        $this->saveOrderTransfer = $I->haveOrderFromQuote($quote, 'DummyPayment01');
        return $this;
    }
}
```

### Cest Test Class

```php
namespace PyzTest\Glue\Orders\RestApi;

use Codeception\Util\HttpCode;

class OrdersRestApiCest
{
    protected OrdersRestApiFixtures $fixtures;

    public function loadFixtures(OrdersApiTester $I): void
    {
        $this->fixtures = $I->loadFixtures(OrdersRestApiFixtures::class);
    }

    /**
     * @depends loadFixtures
     */
    public function requestGetListOfOrders(OrdersApiTester $I): void
    {
        // Arrange
        $token = $I->haveAuthorizationToGlue($this->fixtures->getCustomerWithOrders())->getAccessToken();
        $I->amBearerAuthenticated($token);

        // Act
        $I->sendGET($I->formatUrl(OrdersRestApiConfig::RESOURCE_ORDERS));

        // Assert
        $I->seeResponseCodeIs(HttpCode::OK);
        $I->seeResponseIsJson();
        $I->seeResponseMatchesOpenApiSchema();
        $I->amSure('Collection is not empty')->whenI()->seeResponseDataContainsNonEmptyCollection();
        $I->amSure('Resource type is orders')->whenI()->seeResponseDataContainsResourceCollectionOfType('orders');
    }

    /**
     * @depends loadFixtures
     */
    public function requestGetOrderWithoutAuth(OrdersApiTester $I): void
    {
        $I->sendGET($I->formatUrl(OrdersRestApiConfig::RESOURCE_ORDERS));
        $I->seeResponseCodeIs(HttpCode::FORBIDDEN);
        $I->seeResponseMatchesOpenApiSchema();
    }
}
```

### API Tester

```php
namespace PyzTest\Glue\Orders;

use SprykerTest\Glue\Testify\Tester\ApiEndToEndTester;

class OrdersApiTester extends ApiEndToEndTester
{
    use _generated\OrdersApiTesterActions;

    public function buildOrdersUrl(string $uuid, array $includes = []): string
    {
        return $this->formatFullUrl(
            '{resource}/{uuid}' . ($includes ? '?include=' . implode(',', $includes) : ''),
            ['resource' => OrdersRestApiConfig::RESOURCE_ORDERS, 'uuid' => $uuid]
        );
    }
}
```

### API Configuration

```yaml
namespace: PyzTest\Glue\Orders

suites:
    RestApi:
        actor: OrdersApiTester
        modules:
            enabled:
                - Asserts
                - \SprykerTest\Glue\Testify\Helper\GlueRest
                - \SprykerTest\Glue\Testify\Helper\OpenApi3
                - \SprykerTest\Glue\Testify\Helper\JsonPath
                - \SprykerTest\Glue\AuthRestApi\Helper\AuthRestApiHelper
                - \SprykerTest\Shared\Customer\Helper\CustomerDataHelper
                - \SprykerTest\Shared\Product\Helper\ProductDataHelper
            config:
                \SprykerTest\Glue\Testify\Helper\GlueRest:
                    depends: PhpBrowser
                    part: Json
```

### API Helper Methods

```php
// Requests
$I->sendGET($url);
$I->sendPOST($url, $data);
$I->sendPATCH($url, $data);
$I->sendDELETE($url);

// Auth
$token = $I->haveAuthorizationToGlue($customer)->getAccessToken();
$I->amBearerAuthenticated($token);

// Assertions
$I->seeResponseCodeIs(HttpCode::OK);
$I->seeResponseMatchesOpenApiSchema();
$I->seeResponseDataContainsSingleResourceOfType('orders');
$I->seeResponseDataContainsResourceCollectionOfTypeWithSizeOf('orders', 1);
$I->amSure('Description')->whenI()->seeResponseDataContainsEmptyCollection();
```

## Running Tests

```bash
# Unit tests
docker/sdk testing codecept run -c src/Spryker/[Module]/tests/.../codeception.yml
docker/sdk testing codecept run -c path/to/codeception.yml -g Business
docker/sdk testing codecept run -c path/to/codeception.yml Business/FacadeTest
docker/sdk testing codecept run -c path/to/codeception.yml Business/FacadeTest:testMethod

# API tests
docker/sdk testing codecept run -c tests/PyzTest/Glue/Orders/codeception.yml RestApi
docker/sdk testing codecept run -c tests/PyzTest/Glue/Orders/codeception.yml RestApi/OrdersRestApiCest
docker/sdk testing codecept run -c tests/PyzTest/Glue/Orders/codeception.yml RestApi --debug

# Build after adding helpers
docker/sdk testing codecept build -c path/to/codeception.yml
```

## Review Checklist

1. ✅ Expressive test names (given/when/then or outcome-focused)
2. ✅ AAA structure with comments, max 3 lines per section
3. ✅ Tests entry points (Facades, Controllers), not internal flows
4. ✅ DataBuilders for transfers, helpers for entities
5. ✅ Constants for hardcoded values
6. ✅ Per-test setup, no global state
7. ✅ Mocks only for external dependencies
8. ✅ API: Cest format, fixtures, `@depends`, OpenAPI validation
9. ✅ Assertions verify outcomes, not implementation

WHY: Tests as documentation, maintainability, entry-point focus ensures integration testing, fixtures enable data reuse, OpenAPI validation ensures API contract compliance.

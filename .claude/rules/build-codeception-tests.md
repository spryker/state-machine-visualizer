---
paths: "src/**/tests/**, tests/**"
---

CRITICAL: SAY YOU READ IT if you read it

**Testing rule**
Codeception tests MUST follow Spryker conventions: expressive naming, AAA structure, entry point focus, fixtures for API tests, and helpers for reusable logic.

## Critical Instructions

**Test Naming**: Use `test` prefix with given/when/then pattern or outcome-focused names
**Structure**: Arrange/Act/Assert comments, max 3 lines per section
**Focus**: Test entry points (Facades, Controllers, Commands), verify outcomes not flows
**Setup**: Per-test only, never global setUp for whole class
**Data**: Use DataBuilders for transfers, tester helpers for entities
**Tester**: Access facade via `$this->tester->getFacade()`, factory via `$this->tester->getFactory()`
**Mocking**: Mock external dependencies only (3rd party APIs), not internal components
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

## DO NOT Mock Internal Components

**NEVER mock**: Facade, Plugins, Factory, Repository, EntityManager
**ONLY mock**: Config (when needed), External 3rd party APIs

```php
// ✅ Use real facade
$result = $this->tester->getFacade()->processEntity($transfer);

// ✅ Use real plugin with factory
$plugin = new MyPlugin();
$plugin->setFactory($this->tester->getFactory());

// ✅ Mock config only when needed
$configMock = $this->createMock(Config::class);
$configMock->method('getSomething')->willReturn('value');
$this->tester->getFactory()->setConfig($configMock);

// ✅ Set dependencies via tester
$this->tester->setDependency(DependencyProvider::PLUGINS, []);

// ❌ Never mock facade
$facadeMock = $this->createMock(FacadeInterface::class); // DON'T

// ❌ Never mock plugin
$pluginMock = $this->createMock(PluginInterface::class); // DON'T
```

## Mocking External Dependencies

Mock 3rd party APIs to avoid real network calls.

```php
// Mock external provider
protected function createFacadeWithMockedProvider(): FacadeInterface
{
    $mockProvider = $this->createMock(ExternalProviderInterface::class);
    $mockProvider->method('execute')->willReturn(new Response('Test'));

    $adapter = new VendorAdapter(
        provider: $mockProvider,
        mapper: $this->tester->getFactory()->createDataMapper(),
        config: $this->createMockConfig()->getConfigurations(),
    );

    $plugin = $this->createMock(ProviderPluginInterface::class);
    $plugin->method('getAdapter')->willReturn($adapter);

    $this->tester->setDependency(DependencyProvider::PLUGIN, $plugin);

    return $this->tester->getFacade();
}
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

## Module-Specific Tester

**Location**: `tests/SprykerTest/[Layer]/[Module]/_support/[Module][Layer]Tester.php`

```php
namespace SprykerTest\Zed\ExampleModule;

use Codeception\Actor;

/**
 * @method void wantTo($text)
 * @method void execute($callable)
 * @method \Spryker\Zed\[Module]\Business\[Module]BusinessFactory getFactory()
 * @method \Spryker\Zed\[Module]\Business\[Module]FacadeInterface getFacade()
 * @SuppressWarnings(PHPMD)
 */
class ExampleModuleBusinessTester extends Actor
{
    use _generated\ExampleModuleBusinessTesterActions;

    public function haveEntityWithItems(string $id, array $items): void
    {
        foreach ($items as $item) {
            $this->getFacade()->createEntity(
                (new EntityTransfer())->setId($id)->setItem($item)
            );
        }
    }

    public function seeEntityExists(string $id): void
    {
        $collection = $this->getFacade()->getEntityCollection(
            (new CriteriaTransfer())->setConditions(
                (new ConditionsTransfer())->setIds([$id])
            )
        );

        $this->assertGreaterThan(0, $collection->count());
    }
}
```

**Custom methods**: `have[Entity]()` for data, `see[Entity]()` for assertions

**Use unique IDs** to avoid conflicts:
```php
public function haveEntity(): int
{
    $parent = $this->haveParentEntity([
        'name' => sprintf('Parent_%s', uniqid()),
    ]);

    $entity = $this->haveChildEntity([
        'name' => sprintf('Child_%s', uniqid()),
        'fkParent' => $parent->getId(),
    ]);

    return $entity->getId();
}
```

**After creating**: Run `docker/sdk testing codecept build -c path/to/codeception.yml`

## Communication Layer Plugin Tests

```php
// Test plugin with real facade and factory
public function testPluginMethod(): void
{
    // Arrange
    $this->tester->setDependency(DependencyProvider::PLUGINS, []);
    $plugin = new MyPlugin();
    $plugin->setFactory($this->tester->getFactory());

    // Act
    $result = $plugin->doSomething();

    // Assert
    $this->assertTrue($result);
}

// Test with config mock
public function testPluginWithConfig(): void
{
    // Arrange
    $configMock = $this->createMock(Config::class);
    $configMock->method('getValue')->willReturn('test');
    $this->tester->getFactory()->setConfig($configMock);

    $plugin = new MyPlugin();
    $plugin->setFactory($this->tester->getFactory());

    // Act & Assert
    $this->assertSame('test', $plugin->getConfigValue());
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
suites:
    Business:
        path: Business
        actor: [Module]BusinessTester
        modules:
            enabled:
                - Asserts
                - \SprykerTest\Shared\Testify\Helper\{Environment,ConfigHelper,LocatorHelper,DependencyHelper}
                - \SprykerTest\Zed\Testify\Helper\Business\BusinessHelper
                - \SprykerTest\Shared\Propel\Helper\TransactionHelper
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
        return $this->getLocator()->[module]()->facade()
            ->create[Entity]((new [Entity]Builder($seed))->build());
    }
}
```

**Setup**: Add to `codeception.yml`, run `docker/sdk testing codecept build`, use `$this->tester->have[Entity]()`

## Glue API Tests (Cest Format)

```php
// Fixtures: tests/PyzTest/Glue/[Module]/RestApi/Fixtures/[Module]Fixtures.php
class OrdersFixtures implements FixturesBuilderInterface, FixturesContainerInterface
{
    protected CustomerTransfer $customer;

    public function getCustomer(): CustomerTransfer { return $this->customer; }

    public function buildFixtures(OrdersApiTester $I): FixturesContainerInterface
    {
        $this->customer = $I->haveCustomer();
        $I->haveOrderFromQuote((new QuoteBuilder())->withItem()->build());
        return $this;
    }
}

// Cest: tests/PyzTest/Glue/[Module]/RestApi/[Module]Cest.php
class OrdersRestApiCest
{
    protected OrdersFixtures $fixtures;

    public function loadFixtures(OrdersApiTester $I): void
    {
        $this->fixtures = $I->loadFixtures(OrdersFixtures::class);
    }

    /** @depends loadFixtures */
    public function requestGetOrders(OrdersApiTester $I): void
    {
        // Arrange
        $I->amBearerAuthenticated($I->haveAuthorizationToGlue($this->fixtures->getCustomer())->getAccessToken());

        // Act
        $I->sendGET($I->formatUrl(Config::RESOURCE_ORDERS));

        // Assert
        $I->seeResponseCodeIs(HttpCode::OK);
        $I->seeResponseMatchesOpenApiSchema();
        $I->seeResponseDataContainsResourceCollectionOfType('orders');
    }
}
```

**Key methods**: `$I->sendGET/POST/PATCH/DELETE()`, `$I->seeResponseCodeIs()`, `$I->seeResponseMatchesOpenApiSchema()`

## Running Tests

```bash
docker/sdk testing codecept run -c path/to/codeception.yml [-g Business]
docker/sdk testing codecept build -c path/to/codeception.yml  # After adding helpers
```

## Review Checklist

1. ✅ Expressive test names (given/when/then)
2. ✅ AAA structure, max 3 lines per section
3. ✅ Test entry points, not flows
4. ✅ DataBuilders for transfers
5. ✅ Constants for test data
6. ✅ Per-test setup only
7. ✅ Mock external dependencies only
8. ✅ Access via `$this->tester->getFacade/getFactory()`
9. ✅ API: Cest, fixtures, `@depends`, OpenAPI
10. ✅ Assert outcomes, not implementation

WHY (this part of the instruction MUST be skipped by Agent, this block is for humans only):
- Rule in [Spryker Testing Guidelines](https://docs.spryker.com/docs/dg/dev/guidelines/testing-guidelines/testing-guidelines)
- Tests serve as living documentation of system behavior and API contracts
- Expressive naming and AAA structure improve maintainability and readability
- Integration focus tests real module interactions rather than isolated units
- DataBuilders enable test data reuse and reduce duplication across test suites
- Entry point testing ensures API compliance without testing implementation details
- Per-test setup prevents test interdependencies and flaky tests


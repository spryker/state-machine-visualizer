---
paths: "tests/**/*.php, vendor/**/tests/**/*.php"
description: Enforce Spryker testing conventions using Codeception framework
---

# Test Architecture

## Test Organization

Tests mirror source structure:
```
tests/[Org]Test/[App]/[Module]/
  ├── Business/              # Business layer tests
  ├── Communication/         # Communication layer tests
  ├── Persistence/           # Persistence layer tests
  ├── Client/                # Client layer tests
  ├── Service/               # Service layer tests
  └── _support/              # Helpers and fixtures
      ├── Helper/
      └── [Module][App]Tester.php
```

## Test Types by Layer

### Business Layer Tests
- **Focus**: Facade methods (public API)
- **Test**: Business logic, workflows, validations
- **Mock**: External dependencies (Clients, other Facades)
- **Don't Test**: Internal models directly

```php
// Example structure
class ProcessOrderFacadeTest extends Unit
{
    protected ProcessOrderFacadeTester $tester;

    public function testProcessOrderCreatesOrderSuccessfully(): void
    {
        // Arrange
        $orderTransfer = $this->tester->haveOrder();

        // Act
        $orderResponseTransfer = $this->tester->getFacade()->processOrder($orderTransfer);

        // Assert
        $this->assertTrue($orderResponseTransfer->getIsSuccess());
    }
}
```

### Communication Layer Tests
- **Focus**: Controllers, Plugins, Console Commands
- **Test**: Request/response handling, routing, form processing
- **Mock**: Facade calls

### Persistence Layer Tests
- **Focus**: Repository, EntityManager
- **Test**: Query logic, data persistence, entity mapping
- **Use**: Database fixtures via Helpers

### Client Layer Tests
- **Focus**: Client interface methods
- **Test**: Zed stubs, storage access, search queries
- **Mock**: External connections (Redis, Elasticsearch, HTTP)

### Service Layer Tests
- **Focus**: Service interface methods
- **Test**: Stateless transformations, utilities
- **No Mocks**: Pure functions

## Test Naming Convention

### Method Names
Pattern: `test[Action][Scenario][ExpectedResult]()`

Examples:
```php
testCreateCustomerCreatesCustomerSuccessfully()
testUpdateProductThrowsExceptionWhenSkuNotFound()
testValidateOrderReturnsErrorWhenAmountIsNegative()
testExpandCartItemsAddsProductDataToCartItems()
```

### Given/When/Then (for complex scenarios)
```php
testGivenActiveCustomerWhenPlacingOrderThenOrderIsCreated()
testGivenInvalidEmailWhenRegisteringThenValidationFails()
```

## Test Structure (AAA Pattern)

```php
public function testMethodNameDescribesScenario(): void
{
    // Arrange - Setup test data and dependencies
    $transfer = (new CustomerTransfer())->setEmail('test@example.com');

    // Act - Execute the method under test
    $result = $this->tester->getFacade()->processCustomer($transfer);

    // Assert - Verify expected outcomes
    $this->assertTrue($result->getIsSuccess());
    $this->assertNotNull($result->getCustomerId());
}
```

**Rules**:
- Maximum 5-7 lines per section
- Extract complex setup to Helper methods
- One logical assertion per test (multiple assertion calls OK if related)
- No nested logic or conditionals in tests

## Codeception Helpers

### Purpose
- Encapsulate test data creation
- Provide readable test fixtures
- Reusable setup logic across tests

### Location
`tests/[Org]Test/[App]/[Module]/_support/Helper/[Module]Helper.php`

### Pattern
```php
class CustomerHelper extends Module
{
    public function haveCustomer(array $override = []): CustomerTransfer
    {
        $customerTransfer = (new CustomerBuilder($override))->build();

        return $this->getLocator()
            ->customer()
            ->facade()
            ->createCustomer($customerTransfer);
    }

    public function haveActiveCustomerWithOrders(int $orderCount = 1): CustomerTransfer
    {
        $customerTransfer = $this->haveCustomer(['status' => 'active']);

        for ($i = 0; $i < $orderCount; $i++) {
            $this->getOrderHelper()->haveOrderForCustomer($customerTransfer);
        }

        return $customerTransfer;
    }
}
```

### Usage in Tests
```php
// Good - Readable, descriptive
$customer = $this->tester->haveActiveCustomerWithOrders(3);

// Bad - Verbose setup in test method
$customer = new CustomerTransfer();
$customer->setEmail('test@example.com');
$customer->setStatus('active');
// ... 10 more lines
```

## Mocking Guidelines

### When to Mock
- External module dependencies (Facades, Clients, Services)
- Third-party services (APIs, messaging queues)
- Time-dependent operations (use `$this->tester->mockCurrentTime()`)

### When NOT to Mock
- Transfer objects (use real objects)
- Internal module components
- Database operations (use fixtures instead)
- Simple data transformations

### Mock Pattern
```php
public function testProcessOrderCallsPaymentFacade(): void
{
    // Arrange
    $paymentFacadeMock = $this->createMock(PaymentFacadeInterface::class);
    $paymentFacadeMock->expects($this->once())
        ->method('processPayment')
        ->willReturn((new PaymentResponseTransfer())->setIsSuccess(true));

    $this->tester->setDependency(
        CheckoutDependencyProvider::FACADE_PAYMENT,
        $paymentFacadeMock
    );

    // Act & Assert
    $result = $this->tester->getFacade()->processOrder($orderTransfer);
    $this->assertTrue($result->getIsSuccess());
}
```

## Transfer Object Testing

### Use Builders
```php
use Generated\Shared\DataBuilder\CustomerBuilder;

// Good
$customerTransfer = (new CustomerBuilder([
    'email' => 'test@example.com',
]))->build();

// Bad
$customerTransfer = new CustomerTransfer();
$customerTransfer->setEmail('test@example.com');
$customerTransfer->setFirstName('John');
// ... many setters
```

### Required Fields
Always provide required transfer fields in builders or helpers.

## Database Testing

### Fixtures via Helpers
```php
// In Helper
public function haveProductInDatabase(array $override = []): ProductTransfer
{
    $productEntity = SpyProductQuery::create()
        ->filterBySku($override['sku'] ?? 'TEST-SKU-' . uniqid())
        ->findOneOrCreate();

    $productEntity->fromArray($override);
    $productEntity->save();

    return $this->mapEntityToTransfer($productEntity);
}
```

### Cleanup
- Database rolls back automatically after each test (Db module in codeception.yml)
- No manual cleanup needed
- Use transactions for test isolation

## Plugin Testing

### Test via Integration Point
```php
// Good - Test plugin through dependency provider
public function testCustomerExpanderPluginAddsOrderCount(): void
{
    // Arrange
    $customerTransfer = $this->tester->haveCustomer();
    $this->tester->haveOrder(['fk_customer' => $customerTransfer->getIdCustomer()]);

    // Act - Plugin executes via facade that uses it
    $expandedCustomer = $this->tester->getFacade()->expandCustomer($customerTransfer);

    // Assert
    $this->assertSame(1, $expandedCustomer->getOrderCount());
}
```

### Don't Test Plugins in Isolation
```php
// Bad - Testing plugin directly
$plugin = new CustomerOrderCountExpanderPlugin();
$result = $plugin->expand($customerTransfer); // Wrong
```

## Anti-Patterns (Avoid)

### ❌ Testing Internal Models
```php
// Bad - Internal business model
$model = new OrderProcessor($dependencies);
$result = $model->process($order);

// Good - Public facade
$result = $this->tester->getFacade()->processOrder($order);
```

### ❌ Global Setup in setUp()
```php
// Bad - Shared state across tests
protected function setUp(): void
{
    parent::setUp();
    $this->customer = $this->tester->haveCustomer();
}

// Good - Setup per test
public function testSomething(): void
{
    $customer = $this->tester->haveCustomer();
    // ...
}
```

### ❌ Testing Flows Instead of Outcomes
```php
// Bad - Testing internal flow
$mock->expects($this->at(0))->method('methodA');
$mock->expects($this->at(1))->method('methodB');

// Good - Testing outcome
$result = $this->tester->getFacade()->process($input);
$this->assertTrue($result->getIsSuccess());
```

### ❌ Multiple Unrelated Assertions
```php
// Bad - Multiple scenarios in one test
public function testCustomerOperations(): void
{
    $customer = $this->tester->haveCustomer();
    $this->assertNotNull($customer->getIdCustomer());

    $updated = $this->tester->getFacade()->updateCustomer($customer);
    $this->assertTrue($updated->getIsSuccess());

    $deleted = $this->tester->getFacade()->deleteCustomer($customer);
    $this->assertTrue($deleted);
}

// Good - Separate focused tests
public function testCreateCustomerReturnsCustomerWithId(): void { /* ... */ }
public function testUpdateCustomerSucceeds(): void { /* ... */ }
public function testDeleteCustomerSucceeds(): void { /* ... */ }
```

## Best Practices Summary

1. **Test Entry Points**: Controllers, Facades, Console Commands, Plugins (via integration)
2. **Focus on Outcomes**: What happened, not how it happened
3. **Use Helpers**: Extract setup logic for readability
4. **Real Transfers**: Don't mock transfer objects
5. **Mock External**: Only mock dependencies outside your module
6. **One Scenario**: One test method tests one scenario
7. **AAA Pattern**: Arrange, Act, Assert sections
8. **Descriptive Names**: Method name describes the scenario and expected result
9. **Database Fixtures**: Use helpers, let Codeception handle cleanup
10. **No Global State**: Setup per test method, not in setUp()

## Codeception Configuration

Tests use `codeception.yml` in module root:
```yaml
namespace: [Org]Test\[App]\[Module]
paths:
    tests: tests
    support: _support
settings:
    bootstrap: _bootstrap.php
coverage:
    enabled: true
    include:
        - src/*.php
suites:
    Business:
        path: Business
        actor: [Module][App]Tester
        modules:
            enabled:
                - \SprykerTest\Shared\Testify\Helper\Environment
                - \SprykerTest\Shared\Testify\Helper\ConfigHelper
                - \SprykerTest\Shared\Testify\Helper\DependencyHelper
                - \[Org]Test\[App]\[Module]\Helper\[Module]Helper
```

## Running Tests

```bash
# Via Docker
docker/sdk testing -x
docker/sdk console codecept run -c path/to/module

# Run specific suite
vendor/bin/codecept run -c vendor/spryker/module-name Business

# Run specific test
vendor/bin/codecept run -c vendor/spryker/module-name Business:ProcessOrderFacadeTest

# With coverage
vendor/bin/codecept run -c vendor/spryker/module-name --coverage-xml
```

---

**IMPORTANT**: Always test public API (Facades, Clients, Services) not internal implementation. Focus on behavior and outcomes, not implementation details.

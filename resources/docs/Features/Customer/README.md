# Customer

## What It Does
Manages customer lifecycle including registration, authentication, profile management, and address management for both B2C and B2B scenarios.

## Quick Start
```php
$customerTransfer = (new CustomerTransfer())
    ->setEmail('customer@example.com')
    ->setPassword('secure-password')
    ->setFirstName('John')
    ->setLastName('Doe');

$customerResponse = $this->customerFacade->registerCustomer($customerTransfer);

if ($customerResponse->getIsSuccess()) {
    $customer = $customerResponse->getCustomerTransfer();
}
```

## Integration Requirements

### Required Modules
- Customer: Core customer management
- Mail: Customer email notifications
- Locale: Customer locale handling
- Session: Customer session management
- User: Backend user connection
- Auth: Authentication mechanism

### Required Configuration
```php
namespace Pyz\Zed\Customer;

use Spryker\Zed\Customer\CustomerConfig as SprykerCustomerConfig;

class CustomerConfig extends SprykerCustomerConfig
{
    protected const CUSTOMER_REFERENCE_PREFIX = 'DE--';

    protected const MIN_LENGTH_CUSTOMER_PASSWORD = 8;

    protected const SESSION_CUSTOMER_TRANSFER_KEY = 'customer transfer';
}
```

### Required Plugins
```php
namespace Pyz\Zed\Customer;

use Spryker\Zed\Customer\CustomerDependencyProvider as SprykerCustomerDependencyProvider;
use Spryker\Zed\CustomerTransferUsernameExpanderPlugin;

class CustomerDependencyProvider extends SprykerCustomerDependencyProvider
{
    protected function getCustomerTransferExpanderPlugins(): array
    {
        return [
            new CustomerTransferUsernameExpanderPlugin(),
            new CompanyUserReloadCustomerTransferExpanderPlugin(),
            new IsActiveCompanyUserExistsCustomerTransferExpanderPlugin(),
            new PermissionCustomerExpanderPlugin(),
        ];
    }

    protected function getPostCustomerRegistrationPlugins(): array
    {
        return [
            new CompanyUserInvitationPostCustomerRegistrationPlugin(),
        ];
    }

    protected function getCustomerAnonymizerPlugins(): array
    {
        return [
            new CustomerUnsubscribePlugin(),
            new RemoveCustomerFromGroupPlugin(),
        ];
    }
}
```

## Usage Examples

### Creating a Customer
```php
$customerTransfer = (new CustomerTransfer())
    ->setEmail('customer@example.com')
    ->setFirstName('John')
    ->setLastName('Doe')
    ->setPassword('secure-password')
    ->setSalutation('Mr');

$customerResponse = $this->customerFacade->addCustomer($customerTransfer);
```

### Registering a Customer with Email Confirmation
```php
$customerTransfer = (new CustomerTransfer())
    ->setEmail('customer@example.com')
    ->setPassword('secure-password')
    ->setFirstName('John')
    ->setLastName('Doe');

$customerResponse = $this->customerFacade->registerCustomer($customerTransfer);

// Confirmation email sent with registration key
// Customer confirms via link with registration key
$confirmedCustomer = $this->customerFacade->confirmCustomerRegistration($customerTransfer);
```

### Managing Customer Addresses
```php
$addressTransfer = (new AddressTransfer())
    ->setFkCustomer($customerTransfer->getIdCustomer())
    ->setFirstName('John')
    ->setLastName('Doe')
    ->setAddress1('Example Street 1')
    ->setCity('Berlin')
    ->setZipCode('10115')
    ->setFkCountry(60)
    ->setIsDefaultBilling(true)
    ->setIsDefaultShipping(true);

$addressTransfer = $this->customerFacade->createAddress($addressTransfer);
```

### Password Reset Flow
```php
// Step 1: Customer requests password reset
$customerTransfer = (new CustomerTransfer())->setEmail('customer@example.com');
$customerResponse = $this->customerFacade->sendPasswordRestoreMail($customerTransfer);

// Step 2: Customer uses restore key from email
$customerTransfer->setRestorePasswordKey('generated-key')
    ->setPassword('new-secure-password');
$customerResponse = $this->customerFacade->restorePassword($customerTransfer);
```

### Checking Email Availability
```php
$emailExists = $this->customerFacade->hasEmail('customer@example.com');

if (!$emailExists) {
    // Email available for registration
}
```

### Retrieving Customer Collection
```php
$customerCollectionTransfer = (new CustomerCollectionTransfer())
    ->setFilter((new FilterTransfer())->setLimit(10)->setOffset(0))
    ->setPagination(new PaginationTransfer());

$customerCollection = $this->customerFacade->getCustomerCollection($customerCollectionTransfer);

foreach ($customerCollection->getCustomers() as $customer) {
    // Process customer
}
```

### Customer Anonymization
```php
$customerTransfer = $this->customerFacade->findCustomerById($customerId);
$this->customerFacade->anonymizeCustomer($customerTransfer);
```

## Key Facades & Methods

| Facade | Method | Purpose |
|--------|--------|---------|
| CustomerFacade | registerCustomer() | Registers new customer with email confirmation |
| CustomerFacade | addCustomer() | Creates customer without confirmation flow |
| CustomerFacade | confirmCustomerRegistration() | Confirms customer registration via key |
| CustomerFacade | hasEmail() | Checks if email already exists |
| CustomerFacade | sendPasswordRestoreMail() | Initiates password reset flow |
| CustomerFacade | restorePassword() | Completes password reset with key |
| CustomerFacade | updateCustomer() | Updates customer profile data |
| CustomerFacade | getCustomer() | Retrieves customer by ID |
| CustomerFacade | findCustomerByEmail() | Finds customer by email address |
| CustomerFacade | getCustomerCollection() | Retrieves paginated customer list |
| CustomerFacade | createAddress() | Creates new customer address |
| CustomerFacade | updateAddress() | Updates existing address |
| CustomerFacade | getAddress() | Retrieves address by ID |
| CustomerFacade | deleteAddress() | Soft deletes customer address |
| CustomerFacade | anonymizeCustomer() | Anonymizes customer data for GDPR |

## Transfer Objects

### CustomerTransfer
```xml
<transfer name="Customer">
    <property name="idCustomer" type="int"/>
    <property name="customerReference" type="string"/>
    <property name="email" type="string"/>
    <property name="firstName" type="string"/>
    <property name="lastName" type="string"/>
    <property name="password" type="string"/>
    <property name="newPassword" type="string"/>
    <property name="salutation" type="string"/>
    <property name="gender" type="string"/>
    <property name="dateOfBirth" type="string"/>
    <property name="company" type="string"/>
    <property name="phone" type="string"/>
    <property name="addresses" type="Addresses"/>
    <property name="billingAddress" type="Address[]" singular="billingAddress"/>
    <property name="shippingAddress" type="Address[]" singular="shippingAddress"/>
    <property name="defaultBillingAddress" type="string"/>
    <property name="defaultShippingAddress" type="string"/>
    <property name="registrationKey" type="string"/>
    <property name="confirmationLink" type="string"/>
    <property name="restorePasswordKey" type="string"/>
    <property name="restorePasswordLink" type="string"/>
    <property name="restorePasswordDate" type="string"/>
    <property name="isGuest" type="bool"/>
    <property name="anonymizedAt" type="string"/>
    <property name="locale" type="Locale"/>
</transfer>
```

**Key fields:**
- `idCustomer` (int): Primary identifier
- `customerReference` (string): Unique external reference
- `email` (string): Unique email address for login
- `password` (string): Hashed password
- `registrationKey` (string): Email confirmation token
- `restorePasswordKey` (string): Password reset token
- `isGuest` (bool): Guest checkout indicator
- `anonymizedAt` (string): GDPR anonymization timestamp

### CustomerResponseTransfer
```xml
<transfer name="CustomerResponse">
    <property name="isSuccess" type="bool"/>
    <property name="customerTransfer" type="Customer"/>
    <property name="errors" type="CustomerError[]" singular="error"/>
    <property name="messages" type="Message[]" singular="message"/>
</transfer>
```

**Key fields:**
- `isSuccess` (bool): Operation success indicator
- `customerTransfer` (Customer): Customer data
- `errors` (CustomerError[]): Validation/operation errors

### AddressTransfer
```xml
<transfer name="Address">
    <property name="idCustomerAddress" type="int"/>
    <property name="fkCustomer" type="int"/>
    <property name="salutation" type="string"/>
    <property name="firstName" type="string"/>
    <property name="lastName" type="string"/>
    <property name="address1" type="string"/>
    <property name="address2" type="string"/>
    <property name="address3" type="string"/>
    <property name="city" type="string"/>
    <property name="zipCode" type="string"/>
    <property name="fkCountry" type="int"/>
    <property name="phone" type="string"/>
    <property name="company" type="string"/>
    <property name="isDefaultBilling" type="bool"/>
    <property name="isDefaultShipping" type="bool"/>
    <property name="isDeleted" type="bool"/>
</transfer>
```

**Key fields:**
- `idCustomerAddress` (int): Address identifier
- `fkCustomer` (int): Foreign key to customer
- `isDefaultBilling` (bool): Default billing address flag
- `isDefaultShipping` (bool): Default shipping address flag
- `isDeleted` (bool): Soft delete flag

## Extension Points

### CustomerTransferExpanderPluginInterface
**When to implement:** Extend customer data with additional attributes from other modules
```php
namespace Spryker\Zed\CustomerExtension\Dependency\Plugin;

interface CustomerTransferExpanderPluginInterface
{
    public function expandTransfer(CustomerTransfer $customerTransfer): CustomerTransfer;
}
```

### PostCustomerRegistrationPluginInterface
**When to implement:** Execute actions after successful customer registration
```php
namespace Spryker\Zed\CustomerExtension\Dependency\Plugin;

interface PostCustomerRegistrationPluginInterface
{
    public function execute(CustomerTransfer $customerTransfer): CustomerTransfer;
}
```

### CustomerAnonymizerPluginInterface
**When to implement:** Anonymize related data when customer is anonymized for GDPR
```php
namespace Spryker\Zed\Customer\Dependency\Plugin;

interface CustomerAnonymizerPluginInterface
{
    public function process(CustomerTransfer $customerTransfer): void;
}
```

### CustomerPreUpdatePluginInterface
**When to implement:** Validate or modify customer data before update
```php
namespace Spryker\Zed\CustomerExtension\Dependency\Plugin;

interface CustomerPreUpdatePluginInterface
{
    public function execute(CustomerTransfer $customerTransfer): CustomerResponseTransfer;
}
```

## Architecture Overview

**Module layers:**
- Client: Session management and customer data retrieval for frontend
- Zed: Business logic for customer CRUD, authentication, anonymization
- Persistence: Database operations via Propel ORM
- Yves: Customer frontend pages and forms
- Glue: REST API endpoints for customer management

**Key dependencies:**
- Mail: Email notifications for registration, password reset
- Session: Customer session storage and validation
- Locale: Customer locale preferences
- User: Backend user associations
- Sequence: Customer reference generation

## Common Issues

| Symptom | Cause | Solution |
|---------|-------|----------|
| Registration key expired | Default expiration time too short | Configure longer expiration in CustomerConfig |
| Email already exists error | Duplicate email registration | Check with hasEmail() before registration |
| Password reset link invalid | Key already used or expired | Generate new reset request |
| Address not saving | Missing required country FK | Ensure fkCountry is set with valid country ID |
| Customer not found after login | Session not persisted | Verify session storage configuration |

## Testing

**Entry points to test:**
- `CustomerFacade::registerCustomer()`
- `CustomerFacade::addCustomer()`
- `CustomerFacade::confirmCustomerRegistration()`
- `CustomerFacade::sendPasswordRestoreMail()`
- `CustomerFacade::restorePassword()`
- `CustomerFacade::updateCustomer()`
- `CustomerFacade::createAddress()`
- `CustomerFacade::anonymizeCustomer()`

**Test approach:** Codeception with given/when/then syntax. Test outcomes, not flows.

```php
public function testGivenValidEmailAndPasswordWhenRegisteringCustomerThenCustomerIsCreatedWithRegistrationKey(): void
{
    // Arrange
    $customerTransfer = $this->tester->haveCustomerTransfer();

    // Act
    $customerResponse = $this->tester->getFacade()->registerCustomer($customerTransfer);

    // Assert
    $this->assertTrue($customerResponse->getIsSuccess());
    $this->assertNotEmpty($customerResponse->getCustomerTransfer()->getRegistrationKey());
}
```

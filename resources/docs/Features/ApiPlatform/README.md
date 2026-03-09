# ApiPlatform

## What It Does

Integrates Symfony's API Platform into Spryker for declarative REST API resource definition. Generates type-safe PHP resource classes from YAML schemas for GlueStorefront and GlueBackend APIs with automatic validation, OpenAPI documentation, and service registration.

## Quick Start

```yaml
# src/Spryker/Store/resources/api/backend/stores.resource.yml
resource:
    name: Stores
    shortName: stores
    provider: Spryker\Glue\Store\Api\Backend\Provider\StoresBackendProvider
    operations:
        - type: Get
        - type: GetCollection
```

```bash
docker/sdk glue api:generate backend
```

## Integration Requirements

### Required Modules

- ApiPlatform: Core module providing schema-based code generation
- Glue: Base application layer for API endpoints (GlueBackend or GlueStorefront)
- Symfony API Platform Bundle: Community-driven API Platform framework

### Required Configuration

```php
// config/GlueBackend/packages/spryker_api_platform.php
use Symfony\Config\SprykerApiPlatformConfig;

return static function (SprykerApiPlatformConfig $sprykerApiPlatform): void {
    $sprykerApiPlatform->apiTypes(['backend']);

    $sprykerApiPlatform->sourceDirectories([
        'src/Spryker',
        'src/SprykerFeature',
        'src/Pyz',
    ]);
};
```

```php
// config/GlueStorefront/packages/spryker_api_platform.php
return static function (SprykerApiPlatformConfig $sprykerApiPlatform): void {
    $sprykerApiPlatform->apiTypes(['storefront']);

    $sprykerApiPlatform->sourceDirectories([
        'src/Spryker',
        'src/Pyz',
    ]);
};
```

### Required Plugins

No manual plugin registration required. `ApiResourceServiceRegistrationPass` automatically registers Provider and Processor services from schema files.

## Usage Examples

### Define Backend API Resource

```yaml
# src/Pyz/Store/resources/api/backend/stores.resource.yml
resource:
    name: Stores
    shortName: stores
    description: Store management API for Backend operations

    provider: Spryker\Glue\Store\Api\Backend\Provider\StoresBackendProvider
    processor: Spryker\Glue\Store\Api\Backend\Processor\StoresBackendProcessor

    paginationEnabled: true
    paginationItemsPerPage: 10

    operations:
        - type: Post
          validationGroups: ['Default', 'stores:create']
        - type: Patch
          validationGroups: ['Default', 'stores:update']
        - type: Get
        - type: GetCollection

    properties:
        name:
            type: string
            description: Store identifier
            writable: true
            required: true
            identifier: true
            openapiContext:
                example: EU_STORE

        timezone:
            type: string
            description: Store timezone
            openapiContext:
                example: Europe/Berlin
```

### Add Validation Rules

```yaml
# src/Pyz/Store/resources/api/backend/stores.validation.yml
post:
    name:
        - NotBlank:
              message: Store name is required
        - Length:
              min: 2
              max: 255
        - Regex:
              pattern: '/^[A-Z][A-Z0-9_]*$/'
              message: Store name must contain only uppercase letters, numbers, and underscores

    timezone:
        - Timezone:
              message: Invalid timezone format

patch:
    name:
        - Optional:
              constraints:
                  - Length:
                        min: 2
                        max: 255
```

### Implement Provider

```php
// src/Pyz/Glue/Store/Api/Backend/Provider/StoresBackendProvider.php
namespace Spryker\Glue\Store\Api\Backend\Provider;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use Generated\Api\Backend\StoresBackendResource;

class StoresBackendProvider implements ProviderInterface
{
    public function __construct(protected StoreFacadeInterface $storeFacade)
    {
    }

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): object|array|null
    {
        $name = $uriVariables['name'] ?? null;

        if ($name === null) {
            return $this->provideCollection();
        }

        $storeTransfer = $this->storeFacade->getStoreByName($name);

        return $storeTransfer ? StoresBackendResource::fromArray($storeTransfer->toArray()) : null;
    }

    protected function provideCollection(): array
    {
        $storeTransfers = $this->storeFacade->getAllStores();

        return array_map(
            fn($transfer) => StoresBackendResource::fromArray($transfer->toArray()),
            $storeTransfers
        );
    }
}
```

### Implement Processor

```php
// src/Pyz/Glue/Store/Api/Backend/Processor/StoresBackendProcessor.php
namespace Spryker\Glue\Store\Api\Backend\Processor;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use Generated\Api\Backend\StoresBackendResource;

class StoresBackendProcessor implements ProcessorInterface
{
    public function __construct(protected StoreFacadeInterface $storeFacade)
    {
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): StoresBackendResource
    {
        // Convert resource to transfer
        $storeTransfer = (new StoreTransfer())->fromArray($data->toArray());

        // Process based on operation
        $storeTransfer = match($operation->getName()) {
            '_api_/backend/stores_post' => $this->storeFacade->createStore($storeTransfer),
            '_api_/backend/stores_patch' => $this->storeFacade->updateStore($storeTransfer),
            default => throw new \RuntimeException('Unsupported operation'),
        };

        return StoresBackendResource::fromArray($storeTransfer->toArray());
    }
}
```

## Key Facades & Methods

| Component | Method | Purpose |
|-----------|--------|---------|
| ApiGenerateCommand | execute() | Generates PHP resource classes from YAML schemas |
| ApiDebugCommand | execute() | Debugs API resource configuration |
| ResourceGenerator | generate() | Orchestrates schema loading, merging, validation, and code generation |
| SchemaFinder | findSchemas() | Discovers .resource.yml and .validation.yml files |
| SchemaMerger | merge() | Merges schemas across project layers (Spryker/SprykerFeature/Pyz) |
| SchemaValidator | validate() | Validates schema structure and references |
| ClassGenerator | generate() | Generates PHP classes with API Platform attributes |

## Resource Schema Structure

### Resource Definition (.resource.yml)

```yaml
resource:
    name: string                    # Full resource name (e.g., "Stores")
    shortName: string               # URL segment (e.g., "stores")
    description: string             # Resource description
    provider: string                # Fully qualified class name implementing ProviderInterface
    processor: string               # Fully qualified class name implementing ProcessorInterface
    paginationEnabled: boolean      # Enable pagination
    paginationItemsPerPage: integer # Items per page
    paginationMaximumItemsPerPage: integer # Maximum items per page a client can request
    paginationClientEnabled: boolean # Allow clients to toggle pagination via query parameter
    paginationClientItemsPerPage: boolean # Allow clients to set items per page via query parameter
    operations:                     # Array of operations
        - type: Get|GetCollection|Post|Patch|Delete
          validationGroups: []      # Optional validation groups
          security: string          # Optional security expression
    properties:
        propertyName:
            type: string|integer|array|boolean
            description: string
            writable: boolean       # Can be written via API
            readable: boolean       # Can be read via API
            identifier: boolean     # Is resource identifier
            required: boolean       # Required on create
            default: mixed          # Default value for the property
            openapiContext:         # OpenAPI documentation
                example: mixed
```

### Validation Schema (.validation.yml)

```yaml
post:                               # Operation type
    propertyName:
        - NotBlank:                 # Symfony validator constraint
              message: string
        - Length:
              min: integer
              max: integer
        - Regex:
              pattern: string
              message: string
        - Type:
              type: string
        - Optional:                 # For optional fields
              constraints: []

patch:
    propertyName:
        - Optional:
              constraints:
                  - NotBlank: {}
```

## Extension Points

### ProviderInterface

**When to implement:** Reading/fetching resource data

```php
namespace ApiPlatform\State;

interface ProviderInterface
{
    /**
     * @param array<string, mixed> $uriVariables URI variables (e.g., ['name' => 'EU_STORE'])
     * @param array<string, mixed> $context Request context
     * @return object|array|null Single resource, collection, or null if not found
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): object|array|null;
}
```

### ProcessorInterface

**When to implement:** Creating/updating/deleting resource data

```php
namespace ApiPlatform\State;

interface ProcessorInterface
{
    /**
     * @param mixed $data Resource object to process
     * @param array<string, mixed> $uriVariables URI variables
     * @param array<string, mixed> $context Request context
     * @return mixed Processed resource
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): mixed;
}
```

## Architecture Overview

**Module layers:**
- Command: Console commands for generation and debugging
- Generator: Code generation from schemas
- Schema: Schema discovery, loading, merging, validation
- Configuration: API type and directory configuration
- DependencyInjection: Symfony DI integration and compiler passes

**Key dependencies:**
- api-platform/core: Core API Platform functionality
- symfony/validator: Validation constraints
- symfony/serializer: Resource serialization
- symfony/yaml: YAML schema parsing

**Generated resources location:** `src/Generated/Api/{ApiType}/{ResourceName}{ApiType}Resource.php`

## Common Issues

| Symptom | Cause | Solution |
|---------|-------|----------|
| Provider/Processor not found | Service not registered | Run `docker/sdk glue api:generate` to regenerate services |
| Validation not applied | Missing validation schema or wrong operation type | Check `.validation.yml` file matches operation types in `.resource.yml` |
| Schema merge conflict | Duplicate property definitions across layers | Use schema merger priority (Pyz > SprykerFeature > Spryker) |
| Generated class outdated | Schema changed but not regenerated | Run `docker/sdk glue api:generate` after schema changes |
| Resource not found in API | Wrong shortName or missing operations | Debug with `docker/sdk glue api:debug ResourceName --api-type=backend` |

## Testing

**Entry points to test:**
- Provider: `provide()` method for Get/GetCollection operations
- Processor: `process()` method for Post/Patch/Delete operations
- Generated Resources: `toArray()` and `fromArray()` methods

**Test approach:** Codeception with given/when/then syntax

```php
// tests/SprykerTest/Glue/Store/BackendApi/StoresBackendApiTest.php
public function testGivenValidStoreDataWhenCreatingStoreThenStoreIsPersistedAndReturned(): void
{
    // Arrange
    $storeData = ['name' => 'TEST_STORE', 'timezone' => 'Europe/Berlin'];

    // Act
    $response = $this->tester->sendBackendPost('/backend/stores', $storeData);

    // Assert
    $this->tester->assertResponseStatusCode(201);
    $this->tester->assertJsonResponseHasProperty('name', 'TEST_STORE');
}
```

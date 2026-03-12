# Implementation Plan: System Configuration Management

**PRD Source**: [resources/plan/PRD/Features/ConfigurationManagement/configuration-management.prd.md](resources/plan/PRD/Features/ConfigurationManagement/configuration-management.prd.md)

**Generated**: 2026-02-03

---

## Documentation Used

- **Configuration Module** (All layers): [src/Spryker/Configuration/resources/docs/](src/Spryker/Configuration/resources/docs/)
  - [README.md](src/Spryker/Configuration/resources/docs/README.md) - Module overview and architecture
  - [ZED.md](src/Spryker/Configuration/resources/docs/ZED.md) - Zed layer patterns
  - [CLIENT.md](src/Spryker/Configuration/resources/docs/CLIENT.md) - Client layer patterns
  - [SHARED.md](src/Spryker/Configuration/resources/docs/SHARED.md) - Transfer definitions
  - [SERVICE.md](src/Spryker/Configuration/resources/docs/SERVICE.md) - Service layer utilities
- **ACL Module** (Reference for permissions): [src/Spryker/Acl/resources/docs/](src/Spryker/Acl/resources/docs/)
  - [ZED.md](src/Spryker/Acl/resources/docs/ZED.md) - ACL integration patterns

---

## Quality Gates

The following commands must pass after implementing each user story:

### Code Quality
```bash
docker/sdk cli vendor/bin/phpstan analyze src/Spryker/Zed/Configuration
docker/sdk cli vendor/bin/phpstan analyze src/Spryker/Client/Configuration
docker/sdk cli vendor/bin/phpstan analyze src/Spryker/Service/Configuration
docker/sdk cli vendor/bin/phpstan analyze src/Spryker/Shared/Configuration
```

### Testing
```bash
# Unit tests with 80%+ coverage
docker/sdk testing codecept run -c codeception.yml Unit -g Configuration

# Functional tests
docker/sdk testing codecept run -c codeception.yml Functional -g Configuration

# Presentation tests (Backoffice UI)
docker/sdk testing codecept run -c codeception.yml Presentation -g Configuration
```

### Architecture Validation
```bash
# Module dependencies validation
docker/sdk cli vendor/bin/phpstan analyze --configuration=phpstan-architecture.neon

# Transfer object validation
docker/sdk cli console transfer:validate
```

### Security
```bash
# Permission enforcement tests
docker/sdk testing codecept run -c codeception.yml Functional -g ConfigurationSecurity
```

---

## [US-001]: Define and Extend Configuration Schemas

**Priority**: Must Have

### Acceptance Criteria

**AC 1.1**: Define base configuration schema in module YAML file
- System loads configuration schema into database via `console configuration:sync`
- Configuration appears in Backoffice UI within 5 seconds

**AC 1.2**: Extend base configuration from project-level code
- Project-level YAML extends core module YAML
- Both core and extended settings available in database and Backoffice

**AC 1.3**: Override core configuration settings at project level
- Project-level default values override core default values
- Backoffice displays project-level defaults for new stores

### Files to Create

#### Shared Layer - Transfer Definitions

**File**: `src/Spryker/Shared/Configuration/Transfer/configuration.transfer.xml`
**Purpose**: Define all transfer objects for configuration management
**Requirements**:
- Define `ConfigurationSettingTransfer` with properties from SHARED.md documentation
- Define `ConfigurationValueTransfer` for runtime values
- Define `ConfigurationSyncResponseTransfer` for sync command response
- Define `ConfigurationSchemaTransfer` for parsed YAML structures
- Define `ConfigurationFeatureTransfer`, `ConfigurationTabTransfer`, `ConfigurationGroupTransfer` for hierarchical structure
- Define `ConfigurationOptionTransfer`, `ConfigurationConstraintTransfer`, `ConfigurationDependencyTransfer` for schema metadata
- All transfer properties must match documentation specifications

**File**: `src/Spryker/Shared/Configuration/Transfer/configuration_storage.transfer.xml`
**Purpose**: Define storage transfer for P&S
**Requirements**:
- Define `ConfigurationStorageTransfer` with properties for Redis/Elasticsearch storage
- Include key, value, type, scope, scopeIdentifier, updatedAt fields

#### Shared Layer - Constants

**File**: `src/Spryker/Shared/Configuration/ConfigurationConstants.php`
**Purpose**: Define module constants
**Requirements**:
- Define all constants from SHARED.md documentation
- Configuration keys (AVAILABLE_SCOPES, SCOPE_HIERARCHY, CACHE_TTL, etc.)
- Scope constants (SCOPE_GLOBAL, SCOPE_STORE, SCOPE_LOCALE, etc.)
- Value type constants (VALUE_TYPE_STRING, VALUE_TYPE_INTEGER, VALUE_TYPE_BOOLEAN, VALUE_TYPE_ENUM, VALUE_TYPE_JSON)
- Constraint type constants (CONSTRAINT_REQUIRED, CONSTRAINT_REGEX, CONSTRAINT_LENGTH, CONSTRAINT_MIN, CONSTRAINT_MAX)
- Dependency operator constants (DEPENDENCY_OPERATOR_EQUALS, DEPENDENCY_OPERATOR_NOT_EQUALS, etc.)
- Event constants (ENTITY_SPY_CONFIGURATION_VALUE_CREATE/UPDATE/DELETE, CONFIGURATION_VALUE_PUBLISH/UNPUBLISH)
- Storage key constants (STORAGE_KEY_PREFIX, STORAGE_SCHEMA_KEY_PREFIX, CACHE_KEY_PREFIX)
- Error code constants (ERROR_CODE_VALIDATION_FAILED, ERROR_CODE_DEPENDENCY_NOT_MET, etc.)

#### Service Layer - YAML Parsing

**File**: `src/Spryker/Service/Configuration/ConfigurationService.php`
**Purpose**: Service facade for stateless YAML parsing and validation
**Requirements**:
- Implement `parseYamlSchema(string $yamlContent): array` using Symfony YAML component
- Implement `normalizeSchemaStructure(array $parsedYaml): array` to fill defaults
- Implement `mergeSchemaDefinitions(array $coreSchema, array $projectSchema): array` for override logic
- Implement `validateSchemaStructure(array $schema): bool` for validation
- All methods must be stateless (no instance variables, no side effects)

**File**: `src/Spryker/Service/Configuration/ConfigurationServiceFactory.php`
**Purpose**: Factory for service dependencies
**Requirements**:
- Create `createYamlSchemaParser()` method returning `YamlSchemaParserInterface`
- Create `createSchemaMerger()` method returning `SchemaMergerInterface`
- Inject Symfony YAML component dependency

**File**: `src/Spryker/Service/Configuration/Model/Parser/YamlSchemaParser.php`
**Purpose**: Parse and normalize YAML schemas
**Requirements**:
- Implement `YamlSchemaParserInterface`
- Use Symfony YAML component for parsing
- Normalize structure by filling missing optional fields (enabled=true, secret=false, storefront=false)
- Validate required fields present (key, name, type)
- Validate type in allowed list

**File**: `src/Spryker/Service/Configuration/Model/Merger/SchemaMerger.php`
**Purpose**: Merge core and project-level schemas
**Requirements**:
- Implement `SchemaMergerInterface`
- Project settings override core settings with same key
- New project settings appended to schema
- Preserve feature/tab/group hierarchy

#### Zed Layer - Schema Synchronization

**File**: `src/Spryker/Zed/Configuration/Business/ConfigurationFacade.php`
**Purpose**: Business layer facade
**Requirements**:
- Implement `syncConfigurationSchemas(): ConfigurationSyncResponseTransfer`
- Implement all facade methods from ZED.md documentation (27 methods total)
- Delegate to business models

**File**: `src/Spryker/Zed/Configuration/Business/ConfigurationBusinessFactory.php`
**Purpose**: Business layer factory
**Requirements**:
- Create methods for all business models (ConfigurationSchemaSync, ConfigurationSchemaLoader, etc.)
- Inject required dependencies (ConfigurationService, UtilEncryptionService, PublisherFacade, StoreFacade, etc.)

**File**: `src/Spryker/Zed/Configuration/Business/Sync/ConfigurationSchemaSync.php`
**Purpose**: Orchestrate YAML schema synchronization
**Requirements**:
- Implement `ConfigurationSchemaSyncInterface`
- Load YAML schemas from all modules using `ConfigurationSchemaLoader`
- Merge core and project schemas using `ConfigurationSchemaMerger`
- Persist to database using `ConfigurationEntityManager`
- Track processed/skipped/deleted counts
- Return `ConfigurationSyncResponseTransfer`

**File**: `src/Spryker/Zed/Configuration/Business/Sync/ConfigurationSchemaLoader.php`
**Purpose**: Load YAML files from modules
**Requirements**:
- Implement `ConfigurationSchemaLoaderInterface`
- Scan `src/*/resources/config/configuration.yml` in all modules (Spryker, SprykerShop, SprykerFeature, Pyz)
- Use `ConfigurationService->parseYamlSchema()` for parsing
- Return array of parsed schemas with module source information

**File**: `src/Spryker/Zed/Configuration/Business/Sync/ConfigurationSchemaMerger.php`
**Purpose**: Merge schemas from multiple modules
**Requirements**:
- Implement `ConfigurationSchemaMergerInterface`
- Use `ConfigurationService->mergeSchemaDefinitions()` for merge logic
- Handle core module schemas first, then project-level overrides

#### Zed Layer - Console Command

**File**: `src/Spryker/Zed/Configuration/Communication/Console/ConfigurationSyncConsole.php`
**Purpose**: Console command for schema synchronization
**Requirements**:
- Extend `Symfony\Component\Console\Command\Command`
- Command name: `configuration:sync`
- Add `--validate-only` / `-v` option for dry-run
- Call `ConfigurationFacade->syncConfigurationSchemas()`
- Display processed/skipped/deleted counts
- Exit code 0 on success, 1 on errors

#### Zed Layer - Configuration

**File**: `src/Spryker/Zed/Configuration/ConfigurationConfig.php`
**Purpose**: Zed layer configuration
**Requirements**:
- Implement all methods from ZED.md documentation
- `getAvailableScopes(): array` - Default: ['global', 'store']
- `getScopeHierarchy(): array` - Default: ['store', 'global']
- `getConfigurationSchemaPath(): string` - Default: 'resources/config/configuration.yml'
- `getCacheKeyPrefix(): string` - Default: 'configuration:'
- `getCacheTtl(): int` - Default: 3600
- All other config methods from documentation

#### Zed Layer - Dependency Provider

**File**: `src/Spryker/Zed/Configuration/ConfigurationDependencyProvider.php`
**Purpose**: Inject dependencies
**Requirements**:
- Implement all dependency methods from ZED.md documentation
- `getPublisherFacade()` - For P&S event publishing
- `getStoreFacade()` - For store scope resolution
- `getUtilEncryptionService()` - For secret encryption
- `getEventBehaviorFacade()` - For P&S integration
- `getAclFacade()` - For permission checks
- `getUserFacade()` - For audit logging
- Plugin stacks: `getConfigurationScopeValueProviderPlugins()`, `getConfigurationValidatorPlugins()`, `getConfigurationSchemaExpanderPlugins()`, `getConfigurationPostSavePlugins()`

#### Zed Layer - Persistence Schema

**File**: `src/Spryker/Zed/Configuration/Persistence/Propel/Schema/spy_configuration.schema.xml`
**Purpose**: Database schema definition
**Requirements**:
- Define `spy_configuration_setting` table (see ZED.md for full column specification):
  - id_configuration_setting (INTEGER, PK, auto-increment)
  - key (VARCHAR(255), unique, required)
  - name, description, feature_key, feature_name, tab_key, tab_name, group_key, group_name
  - type (VARCHAR(50), required)
  - default_value, options, constraints, dependencies (LONGVARCHAR for JSON)
  - scopes (LONGVARCHAR for JSON array)
  - is_secret, is_storefront, is_enabled (BOOLEAN)
  - timestampable behavior
- Define `spy_configuration_value` table:
  - id_configuration_value (INTEGER, PK, auto-increment)
  - fk_configuration_setting (INTEGER, FK to spy_configuration_setting, CASCADE delete)
  - scope (VARCHAR(50), required)
  - scope_identifier (VARCHAR(255), optional)
  - value (LONGVARCHAR, required - encrypted if is_secret=true)
  - value_hash (VARCHAR(64), optional - SHA-256 for change detection)
  - Unique key on (fk_configuration_setting, scope, scope_identifier)
  - timestampable behavior
  - Event behavior (create/update/delete events for P&S)
- Define `spy_configuration_scope` table:
  - id_configuration_scope (INTEGER, PK, auto-increment)
  - key (VARCHAR(50), unique, required)
  - name (VARCHAR(255), required)
  - hierarchy_order (INTEGER, required)
  - timestampable behavior
- Define `spy_configuration_audit_log` table:
  - id_configuration_audit_log (INTEGER, PK, auto-increment)
  - fk_configuration_setting (INTEGER, FK to spy_configuration_setting, CASCADE delete)
  - fk_user (INTEGER, FK to spy_user, SET NULL on delete)
  - user_email (VARCHAR(255), optional - cached)
  - scope, scope_identifier (VARCHAR)
  - old_value_display, new_value_display (VARCHAR(255) - masked if secret)
  - action (VARCHAR(20): create/update/delete)
  - change_timestamp (TIMESTAMP, required)
  - No timestampable (audit table immutable)

#### Zed Layer - Repository

**File**: `src/Spryker/Zed/Configuration/Persistence/ConfigurationRepository.php`
**Purpose**: Read operations
**Requirements**:
- Implement `ConfigurationRepositoryInterface`
- Implement all repository methods from ZED.md documentation (7 methods)
- Use Propel query objects for database queries
- Use `ConfigurationMapper` for entity to transfer transformation

**File**: `src/Spryker/Zed/Configuration/Persistence/ConfigurationEntityManager.php`
**Purpose**: Write operations
**Requirements**:
- Implement `ConfigurationEntityManagerInterface`
- Implement all entity manager methods from ZED.md documentation (8 methods)
- Use Propel entities for persistence
- Use `ConfigurationMapper` for transfer to entity transformation

**File**: `src/Spryker/Zed/Configuration/Persistence/Propel/Mapper/ConfigurationMapper.php`
**Purpose**: Entity ↔ Transfer transformation
**Requirements**:
- Bidirectional mapping for all entities (SpyConfigurationSetting, SpyConfigurationValue, SpyConfigurationScope, SpyConfigurationAuditLog)
- Deserialize JSON columns (options, constraints, dependencies, scopes) to arrays
- Handle collections and single objects

### Testing

**Test File**: `tests/SprykerTest/Zed/Configuration/Business/ConfigurationFacadeTest.php`
**Test Methods**:
- `testGivenCoreModuleYamlWhenSyncConfigurationSchemasThenSettingsLoadedIntoDatabase()`
- `testGivenProjectLevelYamlWhenSyncConfigurationSchemasThenProjectSettingsExtendCoreSettings()`
- `testGivenProjectLevelOverrideWhenSyncConfigurationSchemasThenProjectDefaultOverridesCoreDefault()`

### Commands to Run

```bash
# Generate transfer objects
docker/sdk cli console transfer:generate

# Generate Propel models
docker/sdk cli console propel:install

# Run schema sync (loads YAML into database)
docker/sdk cli console configuration:sync

# Validate implementation
docker/sdk cli vendor/bin/phpstan analyze src/Spryker/Zed/Configuration
docker/sdk cli vendor/bin/phpstan analyze src/Spryker/Service/Configuration
docker/sdk cli vendor/bin/phpstan analyze src/Spryker/Shared/Configuration

# Run tests
docker/sdk testing codecept run -c codeception.yml Unit -g Configuration
```

---

## [US-002]: Manage Configuration via Backoffice UI

**Priority**: Must Have

### Acceptance Criteria

**AC 2.1**: View configuration organized by hierarchical structure
- Features as top-level navigation, tabs as secondary, groups contain settings
- Page loads 200 settings within 2 seconds

**AC 2.2**: Edit configuration setting with scope selection
- System validates changes within 500 milliseconds
- Value applies only to selected scope
- Other scopes continue using defaults

**AC 2.3**: Search and filter configuration settings
- System returns results within 500 milliseconds
- Feature/tab/group hierarchy preserved in results

### Files to Create

#### Zed Layer - Controllers

**File**: `src/Spryker/Zed/Configuration/Communication/Controller/ListController.php`
**Purpose**: Configuration list and search
**Requirements**:
- `indexAction()` - Display hierarchical configuration list (feature > tab > group > settings)
- `searchAction(Request $request)` - AJAX endpoint for search (returns JSON, <500ms response)
- Use `ConfigurationFacade->getConfigurationSettings()` with criteria
- Render `List/index.twig` template

**File**: `src/Spryker/Zed/Configuration/Communication/Controller/EditController.php`
**Purpose**: Configuration value editing
**Requirements**:
- `editAction(Request $request)` - Display edit form with scope selector
- On POST: validate using `ConfigurationFacade->validateConfigurationValue()`
- On success: save using `ConfigurationFacade->saveConfigurationValue()`
- Cache invalidation and P&S publishing handled by facade
- Render `Edit/edit.twig` template

**File**: `src/Spryker/Zed/Configuration/Communication/Controller/IndexController.php`
**Purpose**: Entry point
**Requirements**:
- `indexAction()` - Redirect to `/configuration/list/`

#### Zed Layer - Forms

**File**: `src/Spryker/Zed/Configuration/Communication/Form/ConfigurationValueForm.php`
**Purpose**: Value edit form
**Requirements**:
- Field: `key` (hidden)
- Field: `scope` (choice dropdown - from available scopes)
- Field: `scopeIdentifier` (choice dropdown - dynamic based on scope using scope value provider plugins)
- Field: `value` (text/textarea/choice based on type from schema)
- Form validation using constraints from schema
- Build form from `ConfigurationSettingTransfer` metadata

**File**: `src/Spryker/Zed/Configuration/Communication/Form/DataProvider/ConfigurationValueFormDataProvider.php`
**Purpose**: Populate form with data and options
**Requirements**:
- Load `ConfigurationSettingTransfer` for schema metadata
- Load current values for all scopes
- Populate scope options from `ConfigurationFacade->getAvailableScopeValues()`
- Populate value options for enum type from schema

**File**: `src/Spryker/Zed/Configuration/Communication/Form/ConfigurationSearchForm.php`
**Purpose**: Search and filter form
**Requirements**:
- Field: `searchQuery` (text input)
- Field: `feature` (choice dropdown)
- Field: `tab` (choice dropdown - dynamic based on feature)
- Field: `group` (choice dropdown - dynamic based on tab)

#### Zed Layer - Tables

**File**: `src/Spryker/Zed/Configuration/Communication/Table/ConfigurationListTable.php`
**Purpose**: Data table for configuration list
**Requirements**:
- Extend `Spryker\Zed\Gui\Communication\Table\AbstractTable`
- Columns: Feature, Tab, Group, Setting Key, Setting Name, Current Value, Scope (badge), Actions (Edit button)
- Load data from `ConfigurationRepository->getConfigurationSettingCollection()`
- Hierarchical grouping by feature > tab > group
- Pagination support (50 items per page)
- Search integration

#### Zed Layer - Templates

**File**: `src/Spryker/Zed/Configuration/Presentation/List/index.twig`
**Purpose**: Configuration list page
**Requirements**:
- Extend `@Gui/Layout/layout.twig`
- Include search form
- Include configuration list table
- Include JavaScript for:
  - Feature/tab/group accordion navigation
  - Real-time search with autocomplete
  - Results highlighting

**File**: `src/Spryker/Zed/Configuration/Presentation/Edit/edit.twig`
**Purpose**: Configuration edit page
**Requirements**:
- Extend `@Gui/Layout/layout.twig`
- Display configuration value form
- Display current values for all scopes (read-only comparison)
- Display scope selector with dynamic scope identifier dropdown
- Display constraints and validation rules from schema
- Display dependency warnings if conditions not met
- Include JavaScript for:
  - Dynamic scope identifier population via AJAX
  - Client-side validation (regex, length, type)
  - Dependency checking

#### Zed Layer - Communication Factory

**File**: `src/Spryker/Zed/Configuration/Communication/ConfigurationCommunicationFactory.php`
**Purpose**: Create communication layer objects
**Requirements**:
- Create methods for forms (`createConfigurationValueForm()`, `createConfigurationSearchForm()`)
- Create methods for form data providers
- Create methods for tables (`createConfigurationListTable()`)
- Inject facade and dependencies

### Testing

**Test File**: `tests/SprykerTest/Zed/Configuration/Presentation/ConfigurationListCest.php`
**Test Methods**:
- `testGivenConfigurationSettingsWhenNavigateToListPageThenPageLoadsWithin2Seconds()`
- `testGivenSearchQueryWhenSearchConfigurationThenResultsReturnWithin500Milliseconds()`
- `testGivenHierarchicalStructureWhenDisplayListThenFeaturesTabsGroupsPreserved()`

**Test File**: `tests/SprykerTest/Zed/Configuration/Communication/Form/ConfigurationValueFormTest.php`
**Test Methods**:
- `testGivenValidValueWhenSubmitFormThenValidationPasses()`
- `testGivenInvalidEnumValueWhenSubmitFormThenValidationFails()`
- `testGivenScopeSelectionWhenChangesScopeThenScopeIdentifierOptionsUpdate()`

### Commands to Run

```bash
# Run presentation tests (Backoffice UI)
docker/sdk testing codecept run -c codeception.yml Presentation -g Configuration

# Performance test for 200 settings load time
docker/sdk testing codecept run -c codeception.yml Presentation ConfigurationListCest:testPageLoadsWithin2Seconds
```

---

## [US-003]: Dual Application Mechanism (Backoffice + Storefront)

**Priority**: Must Have

### Acceptance Criteria

**AC 3.1**: Configuration change applies immediately in Backoffice
- New value stored in spy_configuration table within 500ms
- Backoffice cache invalidated immediately
- Backoffice modules receive new value within 2 seconds

**AC 3.2**: Configuration change publishes to storefront via Publish and Sync
- Configuration published to spy_configuration_storage within 30 seconds
- Storefront Client reads from storage
- Storefront displays updated behavior within 60 seconds

**AC 3.3**: Non-storefront configuration changes do not trigger P&S
- Changes apply immediately in Backoffice within 2 seconds
- No P&S event generated
- spy_configuration_storage not updated

### Files to Create

#### Zed Layer - Cache Management

**File**: `src/Spryker/Zed/Configuration/Business/Cache/ConfigurationCacheManager.php`
**Purpose**: Manage Redis cache for configuration values
**Requirements**:
- Implement `ConfigurationCacheManagerInterface`
- Method: `invalidate(string $key, string $scope, ?string $scopeIdentifier): void` - Invalidate specific cache key
- Method: `clearAll(): void` - Clear entire configuration cache
- Use Redis client to delete cache keys
- Broadcast invalidation to all application instances (Redis pub/sub or cache tag invalidation)

**File**: `src/Spryker/Zed/Configuration/Business/Cache/ConfigurationCacheKeyGenerator.php`
**Purpose**: Generate cache keys
**Requirements**:
- Implement `ConfigurationCacheKeyGeneratorInterface`
- Use `ConfigurationService->generateCacheKey()` for consistent key format
- Format: `config:{key}:{scope}:{identifier}`

#### Zed Layer - Value Reader/Writer

**File**: `src/Spryker/Zed/Configuration/Business/Reader/ConfigurationValueReader.php`
**Purpose**: Read configuration values with caching
**Requirements**:
- Implement `ConfigurationValueReaderInterface`
- Method: `getConfigurationValue(string $key, string $scope, ?string $scopeIdentifier): mixed`
- Check cache first using `ConfigurationCacheManager`
- On cache miss: query database via `ConfigurationRepository`
- Resolve scope hierarchy using `ConfigurationService->resolveScopeHierarchy()`
- Decrypt if secret using `ConfigurationSecretEncryptor`
- Store in cache and return
- Performance target: <50ms at 99th percentile

**File**: `src/Spryker/Zed/Configuration/Business/Writer/ConfigurationValueWriter.php`
**Purpose**: Write configuration values
**Requirements**:
- Implement `ConfigurationValueWriterInterface`
- Method: `saveConfigurationValue(ConfigurationValueTransfer $valueTransfer): ConfigurationValueResponseTransfer`
- Encrypt if secret using `ConfigurationSecretEncryptor`
- Save to database via `ConfigurationEntityManager`
- Invalidate cache using `ConfigurationCacheManager`
- If `is_storefront=true`: publish P&S event using `ConfigurationPublisher`
- Create audit log entry using `ConfigurationAuditLogWriter`
- Performance target: <500ms

#### Zed Layer - Encryption

**File**: `src/Spryker/Zed/Configuration/Business/Encryption/ConfigurationSecretEncryptor.php`
**Purpose**: Encrypt/decrypt secret values
**Requirements**:
- Implement `ConfigurationSecretEncryptorInterface`
- Use `UtilEncryptionService` for AES-256 encryption
- Method: `encrypt(string $plaintext): string`
- Method: `decrypt(string $ciphertext): string`
- Generate value hash (SHA-256) for change detection without decryption

#### Zed Layer - Publisher

**File**: `src/Spryker/Zed/Configuration/Business/Publisher/ConfigurationPublisher.php`
**Purpose**: Publish P&S events
**Requirements**:
- Implement `ConfigurationPublisherInterface`
- Method: `publish(ConfigurationValueTransfer $valueTransfer): void`
- Check `is_storefront` flag
- If true: call `PublisherFacade->triggerEvents([CONFIGURATION_VALUE_PUBLISH], [$idConfigurationValue])`
- Event will be processed by `ConfigurationWritePublisherPlugin` (queue worker)

**File**: `src/Spryker/Zed/Configuration/Communication/Plugin/Publisher/ConfigurationWritePublisherPlugin.php`
**Purpose**: Process P&S events (queue worker)
**Requirements**:
- Implement `PublisherPluginInterface`
- Listen to events: `Entity.spy_configuration_value.create`, `Entity.spy_configuration_value.update`
- Method: `handleBulk(array $eventEntityTransfers, string $eventName): void`
- For each event:
  - Load `ConfigurationValueTransfer` from database
  - Check `is_secret` flag - if true, skip (secrets not published)
  - Transform to `ConfigurationStorageTransfer`
  - Write to `spy_configuration_storage` via Storage module
- Performance target: process events within 30 seconds

#### Zed Layer - Storage Schema

**File**: `src/Spryker/Zed/Configuration/Persistence/Propel/Schema/spy_configuration_storage.schema.xml`
**Purpose**: Storefront storage table
**Requirements**:
- Define `spy_configuration_storage` table:
  - id_configuration_storage (INTEGER, PK, auto-increment)
  - key (VARCHAR(255), unique, required) - Format: configuration:{key}:{scope}:{identifier}
  - data (LONGVARCHAR, required) - JSON-encoded ConfigurationStorageTransfer
  - Unique key on (key)
  - No timestampable (storage is ephemeral, written by P&S)

#### Client Layer

**File**: `src/Spryker/Client/Configuration/ConfigurationClient.php`
**Purpose**: Storefront configuration access
**Requirements**:
- Implement all methods from CLIENT.md documentation (16 methods)
- `getConfigurationValue(string $key, string $scope, ?string $scopeIdentifier): mixed`
- Use storage client to read from Redis/Elasticsearch
- Resolve scope hierarchy using `ConfigurationService`
- Fallback to default value from cached schema if not found
- Performance target: <50ms at 99th percentile

**File**: `src/Spryker/Client/Configuration/ConfigurationClientFactory.php`
**Purpose**: Client factory
**Requirements**:
- Create methods for reader (`createConfigurationStorageReader()`)
- Create methods for cache (`createConfigurationRuntimeCache()`)
- Create methods for resolver (`createConfigurationScopeResolver()`)
- Inject storage client and configuration service

**File**: `src/Spryker/Client/Configuration/Reader/ConfigurationStorageReader.php`
**Purpose**: Read from storage
**Requirements**:
- Implement `ConfigurationStorageReaderInterface`
- Use storage client (Redis/Elasticsearch) to read configuration values
- Storage key format: `configuration:{key}:{scope}:{identifier}`
- Deserialize JSON data to `ConfigurationStorageTransfer`
- Check runtime cache first (L1 cache)
- Cache in runtime for subsequent requests

**File**: `src/Spryker/Client/Configuration/Cache/ConfigurationRuntimeCache.php`
**Purpose**: Runtime cache (PHP memory)
**Requirements**:
- Implement `ConfigurationRuntimeCacheInterface`
- In-memory cache for configuration values within single request
- TTL: 300 seconds (5 minutes)
- Reduces storage client calls

**File**: `src/Spryker/Client/Configuration/ConfigurationDependencyProvider.php`
**Purpose**: Client dependencies
**Requirements**:
- `CLIENT_STORAGE` - Storage client for Redis/Elasticsearch
- `SERVICE_CONFIGURATION` - Configuration service for scope resolution

**File**: `src/Spryker/Client/Configuration/ConfigurationConfig.php`
**Purpose**: Client configuration
**Requirements**:
- `getStorageKeyPrefix(): string` - Default: 'configuration:'
- `getRuntimeCacheTtl(): int` - Default: 300
- `getDefaultScope(): string` - Default: 'global'
- `getStorageClientType(): string` - Default: 'redis'
- `isRuntimeCacheEnabled(): bool` - Default: true

### Testing

**Test File**: `tests/SprykerTest/Zed/Configuration/Business/Writer/ConfigurationValueWriterTest.php`
**Test Methods**:
- `testGivenConfigurationValueWhenSaveThenStoredInDatabaseWithin500Milliseconds()`
- `testGivenStorefrontFlagTrueWhenSaveValueThenPublishAndSyncEventGenerated()`
- `testGivenStorefrontFlagFalseWhenSaveValueThenNoPublishAndSyncEventGenerated()`
- `testGivenSecretValueWhenSaveThenEncryptedInDatabase()`

**Test File**: `tests/SprykerTest/Zed/Configuration/Business/Cache/ConfigurationCacheManagerTest.php`
**Test Methods**:
- `testGivenCachedValueWhenInvalidateThenCacheCleared()`
- `testGivenValueSavedWhenCheckCacheThenNewValueReturnedWithin2Seconds()`

**Test File**: `tests/SprykerTest/Client/Configuration/ConfigurationClientTest.php`
**Test Methods**:
- `testGivenStorefrontConfigurationWhenGetValueThenReadFromStorage()`
- `testGivenValueInStorageWhenGetConfigurationValueThenReturnsWithin50Milliseconds()`
- `testGivenSecretValueWhenGetConfigurationValueThenReturnsNull()`

### Commands to Run

```bash
# Generate storage models
docker/sdk cli console propel:install

# Publish configuration to storage (initial population)
docker/sdk cli console event:trigger -r configuration

# Run P&S queue workers
docker/sdk cli console queue:worker:start

# Run tests
docker/sdk testing codecept run -c codeception.yml Functional -g Configuration
```

---

## [US-004]: Configuration Validation

**Priority**: Must Have

### Acceptance Criteria

**AC 4.1**: Validate configuration value against type constraint
**AC 4.2**: Validate configuration value against regex and length constraints
**AC 4.3**: Validate configuration dependencies across settings

### Files to Create

#### Zed Layer - Validators

**File**: `src/Spryker/Zed/Configuration/Business/Validator/ConfigurationValueValidator.php`
**Purpose**: Orchestrate validation
**Requirements**:
- Implement `ConfigurationValueValidatorInterface`
- Method: `validate(ConfigurationValueTransfer $valueTransfer): ConfigurationValidationResponseTransfer`
- Load setting schema from repository
- Validate type using `ConstraintValidator`
- Validate constraints (regex, length, required) using `ConstraintValidator`
- Validate dependencies using `DependencyValidator`
- Execute custom validator plugins
- Return validation errors if any
- Performance target: <500ms

**File**: `src/Spryker/Zed/Configuration/Business/Validator/ConstraintValidator.php`
**Purpose**: Validate individual constraints
**Requirements**:
- Implement `ConstraintValidatorInterface`
- Use `ConfigurationService` for validation logic:
  - `validateValueAgainstType()` for type checking
  - `validateValueAgainstRegex()` for regex patterns
  - `validateValueLength()` for length constraints
  - `validateEnumValue()` for enum options
- Return array of `ConfigurationErrorTransfer` objects

**File**: `src/Spryker/Zed/Configuration/Business/Validator/DependencyValidator.php`
**Purpose**: Validate cross-setting dependencies
**Requirements**:
- Implement `DependencyValidatorInterface`
- Load dependent configuration values from repository
- Use `ConfigurationService->evaluateDependencyCondition()` for evaluation
- Support operators: equals, not_equals, in, not_in, any, all
- Support nested conditions (recursive structure)
- Return array of `ConfigurationErrorTransfer` objects with specific dependency failure messages

#### Service Layer - Validation Methods

These methods already defined in [US-001] but ensure implementation:

**File**: `src/Spryker/Service/Configuration/Model/Validator/TypeValidator.php`
**File**: `src/Spryker/Service/Configuration/Model/Validator/ConstraintValidator.php`
**File**: `src/Spryker/Service/Configuration/Model/Validator/DependencyEvaluator.php`

### Testing

**Test File**: `tests/SprykerTest/Zed/Configuration/Business/Validator/ConfigurationValueValidatorTest.php`
**Test Methods**:
- `testGivenInvalidEnumValueWhenValidateThenErrorReturned()`
- `testGivenInvalidRegexValueWhenValidateThenErrorReturned()`
- `testGivenDependencyNotMetWhenValidateThenErrorReturned()`
- `testGivenValidValueWhenValidateThenNoErrors()`

**Test File**: `tests/SprykerTest/Service/Configuration/ConfigurationServiceTest.php`
**Test Methods**:
- `testGivenStringValueWhenValidateAgainstIntegerTypeThenReturnsFalse()`
- `testGivenValueTooLongWhenValidateLengthThenReturnsFalse()`
- `testGivenDependencyConditionMetWhenEvaluateThenReturnsTrue()`

### Commands to Run

```bash
# Run validation tests
docker/sdk testing codecept run -c codeception.yml Unit ConfigurationValueValidatorTest
docker/sdk testing codecept run -c codeception.yml Unit ConfigurationServiceTest
```

---

## [US-005]: Secret Management

**Priority**: Must Have

### Acceptance Criteria

**AC 5.1**: Store secret configuration value with encryption
**AC 5.2**: Display masked secret values in Backoffice UI
**AC 5.3**: Prevent secret values from being published to storefront storage

### Files to Create

Encryption implementation already covered in [US-003]. Additional UI requirements:

#### Zed Layer - Secret Handling in Forms

**File**: `src/Spryker/Zed/Configuration/Communication/Form/Type/SecretValueType.php`
**Purpose**: Custom form field type for secret values
**Requirements**:
- Extend `Symfony\Component\Form\AbstractType`
- Render as password input field
- Display masked value (******* + last 3 chars) in placeholder
- Include "Reveal" button that triggers AJAX to decrypt and display for 10 seconds
- After 10 seconds, automatically re-mask value

**File**: `src/Spryker/Zed/Configuration/Communication/Controller/EditController.php` (extend existing)
**Additional Action**: `revealSecretAction(Request $request)`
**Requirements**:
- AJAX endpoint to reveal secret value
- Decrypt using `ConfigurationFacade->getConfigurationValue()` (returns decrypted value in Zed)
- Return JSON with plaintext value
- Log access attempt in audit log

#### Zed Layer - Template Updates

**File**: `src/Spryker/Zed/Configuration/Presentation/Edit/edit.twig` (extend existing)
**Requirements**:
- Use `SecretValueType` for secret fields (when `is_secret=true`)
- Include JavaScript for:
  - "Reveal" button click handler (AJAX to `revealSecretAction`)
  - Display plaintext for 10 seconds
  - Re-mask after timeout
  - Visual indicator of reveal countdown

#### Publisher Plugin - Secret Filtering

**File**: `src/Spryker/Zed/Configuration/Communication/Plugin/Publisher/ConfigurationWritePublisherPlugin.php` (already created in US-003)
**Requirements**:
- Check `is_secret` flag before publishing
- If `is_secret=true`: skip publishing to storage (do not write to spy_configuration_storage)
- Log skipped secret publications for monitoring

### Testing

**Test File**: `tests/SprykerTest/Zed/Configuration/Business/Encryption/ConfigurationSecretEncryptorTest.php`
**Test Methods**:
- `testGivenPlaintextSecretWhenEncryptThenCiphertextReturnedWithin500Milliseconds()`
- `testGivenCiphertextWhenDecryptThenPlaintextReturned()`
- `testGivenEncryptedValueWhenGenerateHashThenSHA256HashReturned()`

**Test File**: `tests/SprykerTest/Zed/Configuration/Communication/Plugin/Publisher/ConfigurationWritePublisherPluginTest.php`
**Test Methods**:
- `testGivenSecretValueWhenPublishThenNotWrittenToStorage()`
- `testGivenNonSecretValueWhenPublishThenWrittenToStorage()`

**Test File**: `tests/SprykerTest/Client/Configuration/ConfigurationClientTest.php` (extend)
**Additional Method**: `testGivenSecretConfigurationWhenGetValueFromClientThenReturnsNull()`

### Commands to Run

```bash
# Security tests
docker/sdk testing codecept run -c codeception.yml Functional -g ConfigurationSecurity

# Verify secrets not in storage
docker/sdk cli console storage:redis:query "configuration:*secret*" # Should return empty
```

---

## [US-006]: Audit Trail

**Priority**: Must Have

### Acceptance Criteria

**AC 6.1**: Record audit log entry for configuration change
**AC 6.2**: View audit log history in Backoffice
**AC 6.3**: Mask secret values in audit log display

### Files to Create

#### Zed Layer - Audit Logging

**File**: `src/Spryker/Zed/Configuration/Business/Writer/ConfigurationAuditLogWriter.php`
**Purpose**: Create audit log entries
**Requirements**:
- Implement `ConfigurationAuditLogWriterInterface`
- Method: `createAuditLog(ConfigurationAuditLogTransfer $auditLogTransfer): ConfigurationAuditLogTransfer`
- Capture user email using `UserFacade->getCurrentUser()`
- Mask secret values in `old_value_display` and `new_value_display` fields using `ConfigurationService->maskSecretValue()`
- Full secret values NOT stored in audit log (only masked display values)
- Performance target: <500ms

**File**: `src/Spryker/Zed/Configuration/Business/Reader/ConfigurationAuditLogReader.php`
**Purpose**: Retrieve audit log entries
**Requirements**:
- Implement `ConfigurationAuditLogReaderInterface`
- Method: `getConfigurationAuditLog(ConfigurationAuditLogCriteriaTransfer $criteriaTransfer): ConfigurationAuditLogCollectionTransfer`
- Support filtering by: date range, user, setting key
- Support pagination (50 entries per page)
- Sort by timestamp descending (newest first)
- Performance target: <2s for 50 entries

#### Zed Layer - Audit Log Controller

**File**: `src/Spryker/Zed/Configuration/Communication/Controller/AuditLogController.php`
**Purpose**: Audit log UI
**Requirements**:
- `indexAction()` - Display audit log with filter form
- `tableAction()` - AJAX endpoint for audit log data table

#### Zed Layer - Audit Log Table

**File**: `src/Spryker/Zed/Configuration/Communication/Table/ConfigurationAuditLogTable.php`
**Purpose**: Data table for audit log
**Requirements**:
- Extend `AbstractTable`
- Columns: Timestamp, User, Setting Key, Setting Name, Old Value, New Value, Scope, Scope Identifier
- Load data from `ConfigurationRepository->getConfigurationAuditLogCollection()`
- Secret values already masked in database (old_value_display, new_value_display)
- Display badge for secrets: "****** (secret value hidden)"
- Pagination support
- Filter by date range, user, setting key

#### Zed Layer - Template

**File**: `src/Spryker/Zed/Configuration/Presentation/AuditLog/index.twig`
**Purpose**: Audit log page
**Requirements**:
- Extend `@Gui/Layout/layout.twig`
- Include filter form (date range picker, user autocomplete, setting key autocomplete)
- Include audit log table
- Display secret value badge for masked entries

#### Integration - Trigger Audit Logging

**File**: `src/Spryker/Zed/Configuration/Business/Writer/ConfigurationValueWriter.php` (already created in US-003)
**Update Requirements**:
- After successful save, create audit log entry
- Capture old value before update (query current value from repository)
- Capture new value from transfer
- Call `ConfigurationAuditLogWriter->createAuditLog()`
- Action type: 'create' for new values, 'update' for existing, 'delete' for deletions

### Testing

**Test File**: `tests/SprykerTest/Zed/Configuration/Business/Writer/ConfigurationAuditLogWriterTest.php`
**Test Methods**:
- `testGivenConfigurationChangeWhenCreateAuditLogThenEntryCreatedWithin500Milliseconds()`
- `testGivenSecretValueWhenCreateAuditLogThenValuesAreMasked()`
- `testGivenNonSecretValueWhenCreateAuditLogThenValuesAreVisible()`

**Test File**: `tests/SprykerTest/Zed/Configuration/Presentation/ConfigurationAuditLogCest.php`
**Test Methods**:
- `testGiven50AuditLogsWhenNavigateToAuditLogPageThenPageLoadsWithin2Seconds()`
- `testGivenAuditLogWithSecretWhenDisplayThenSecretValueMasked()`
- `testGivenDateRangeFilterWhenApplyThenOnlyLogsInRangeDisplayed()`

### Commands to Run

```bash
# Run audit log tests
docker/sdk testing codecept run -c codeception.yml Presentation ConfigurationAuditLogCest
```

---

## [US-007]: Runtime Configuration Access API

**Priority**: Must Have

### Acceptance Criteria

**AC 7.1**: Retrieve configuration value from Zed backend module
**AC 7.2**: Retrieve scoped configuration value from Client layer
**AC 7.3**: Handle missing configuration with fallback to default value

### Files to Create

Reader implementations already created in [US-003]. Ensure complete implementation:

#### Zed Layer - Value Reader (complete)

**File**: `src/Spryker/Zed/Configuration/Business/Reader/ConfigurationValueReader.php`
Ensure implements all requirements from US-003:
- Cache-first lookup
- Scope hierarchy resolution
- Fallback to default value from schema
- Performance target: <50ms

#### Client Layer - Storage Reader (complete)

**File**: `src/Spryker/Client/Configuration/Reader/ConfigurationStorageReader.php`
Ensure implements all requirements from US-003:
- Storage client lookup (Redis/Elasticsearch)
- Runtime cache (L1)
- Scope hierarchy resolution
- Fallback to cached schema default
- Performance target: <50ms

#### Service Layer - Scope Resolution (complete)

**File**: `src/Spryker/Service/Configuration/ConfigurationService.php`
Ensure `resolveScopeHierarchy()` method implements:
- Hierarchy resolution from scope registry
- Parent scope identifier extraction
- Stateless calculation
- Performance target: <10ms

### Testing

**Test File**: `tests/SprykerTest/Zed/Configuration/Business/Reader/ConfigurationValueReaderTest.php`
**Test Methods**:
- `testGivenCachedValueWhenGetConfigurationValueThenReturnsWithin50Milliseconds()`
- `testGivenValueNotFoundInAnyScopeWhenGetConfigurationValueThenReturnsDefaultFromSchema()`
- `testGivenScopeHierarchyWhenGetConfigurationValueThenResolvesFromMostSpecificToGlobal()`

**Test File**: `tests/SprykerTest/Client/Configuration/Reader/ConfigurationStorageReaderTest.php`
**Test Methods**:
- `testGivenValueInStorageWhenGetConfigurationValueThenReturnsWithin50Milliseconds()`
- `testGivenValueNotInStorageWhenGetConfigurationValueThenFallsBackToDefault()`

**Test File**: `tests/SprykerTest/Service/Configuration/Model/Resolver/ScopeHierarchyResolverTest.php`
**Test Methods**:
- `testGivenLocaleIdentifierWhenResolveScopeHierarchyThenReturnsLocaleStoreGlobal()`
- `testGivenStoreIdentifierWhenResolveScopeHierarchyThenReturnsStoreGlobal()`

### Commands to Run

```bash
# Performance tests
docker/sdk testing codecept run -c codeception.yml Functional ConfigurationValueReaderTest::testReturnsWithin50Milliseconds
```

---

## [US-008]: Custom Scopes

**Priority**: Must Have

### Acceptance Criteria

**AC 8.1**: Register global scopes in Configuration module
**AC 8.2**: Define scope value providers for custom scopes
**AC 8.3**: Resolve configuration value with scope hierarchy

### Files to Create

#### Zed Layer - Scope Management

**File**: `src/Spryker/Zed/Configuration/Business/Scope/ScopeResolver.php`
**Purpose**: Resolve scope hierarchy
**Requirements**:
- Implement `ScopeResolverInterface`
- Load scope registry from `ConfigurationRepository->getAllConfigurationScopes()`
- Use `ConfigurationService->resolveScopeHierarchy()` for calculation
- Cache scope registry for performance

**File**: `src/Spryker/Zed/Configuration/Business/Scope/ScopeValueProvider.php`
**Purpose**: Provide available values for scopes
**Requirements**:
- Implement `ScopeValueProviderInterface`
- Method: `getAvailableScopeValues(string $scopeKey): array<string, string>`
- Delegate to registered `ConfigurationScopeValueProviderPluginInterface` plugins
- Built-in providers:
  - `global` - Returns: `['' => 'Global']`
  - `store` - Calls `StoreFacade->getAllStores()`, returns: `['DE' => 'Germany', 'US' => 'United States']`
- Custom providers from plugins (locale, customer_group, region, etc.)

#### Zed Layer - Scope Initialization

**File**: `src/Spryker/Zed/Configuration/Business/Installer/ConfigurationInstaller.php`
**Purpose**: Install default scopes during deployment
**Requirements**:
- Implement `ConfigurationInstallerInterface`
- Create default scopes from `ConfigurationConfig->getAvailableScopes()`
- Set hierarchy order from `ConfigurationConfig->getScopeHierarchy()`
- Persist using `ConfigurationEntityManager->createConfigurationScope()`

**File**: `src/Spryker/Zed/Configuration/Communication/Plugin/Installer/ConfigurationInstallerPlugin.php`
**Purpose**: Installer plugin for Setup module
**Requirements**:
- Implement `InstallerPluginInterface`
- Call `ConfigurationFacade->install()`
- Run during `docker/sdk cli console setup:install`

#### Plugin Interfaces

**File**: `src/Spryker/Zed/ConfigurationExtension/Dependency/Plugin/ConfigurationScopeValueProviderPluginInterface.php`
**Purpose**: Interface for scope value providers
**Requirements**:
- Method: `getScopeKey(): string` - Returns scope key (e.g., 'customer_group')
- Method: `getScopeValues(): array<string, string>` - Returns available values (e.g., ['B2B' => 'Business', 'B2C' => 'Consumer'])

#### Example Plugin Implementation (for documentation)

**File**: `src/Pyz/Zed/Configuration/Communication/Plugin/Configuration/StoreScopeValueProviderPlugin.php`
**Purpose**: Example scope value provider for stores
**Requirements**:
- Implement `ConfigurationScopeValueProviderPluginInterface`
- `getScopeKey()` returns `'store'`
- `getScopeValues()` calls `StoreFacade->getAllStores()` and formats as `['DE' => 'Germany', ...]`

#### Configuration Updates

**File**: `src/Spryker/Zed/Configuration/ConfigurationConfig.php` (update)
**Add Methods**:
- `getAvailableScopes(): array` - Returns: `['global', 'store', 'locale', 'customer_group']`
- `getScopeHierarchy(): array` - Returns: `['customer_group', 'locale', 'store', 'global']` (most specific to general)

### Testing

**Test File**: `tests/SprykerTest/Zed/Configuration/Business/Scope/ScopeResolverTest.php`
**Test Methods**:
- `testGivenScopeRegistryWhenResolveScopeHierarchyThenReturnsCorrectOrder()`
- `testGivenInvalidScopeWhenResolveScopeHierarchyThenThrowsException()`

**Test File**: `tests/SprykerTest/Zed/Configuration/Business/Scope/ScopeValueProviderTest.php`
**Test Methods**:
- `testGivenStoreScopeWhenGetAvailableScopeValuesThenReturnsAllStores()`
- `testGivenCustomScopePluginWhenGetAvailableScopeValuesThenReturnsPluginValues()`

### Commands to Run

```bash
# Install default scopes
docker/sdk cli console setup:install

# Run scope tests
docker/sdk testing codecept run -c codeception.yml Unit ScopeResolverTest
```

---

## [US-009]: Role-Based Access Control

**Priority**: Must Have

### Acceptance Criteria

**AC 9.1**: Define permission rules for configuration groups
**AC 9.2**: Enforce permission checks in Backoffice UI
**AC 9.3**: Hide configuration groups without read permission

### Files to Create

#### Zed Layer - Permission Checker

**File**: `src/Spryker/Zed/Configuration/Business/Permission/ConfigurationPermissionChecker.php`
**Purpose**: Check user permissions via ACL
**Requirements**:
- Implement `ConfigurationPermissionCheckerInterface`
- Method: `checkConfigurationAccess(UserTransfer $user, string $featureKey, string $operation): bool`
- Permission format: `configuration:{feature}:{group}:read` or `configuration:{feature}:{group}:write`
- Delegate to `AclFacade->checkAccess($user, 'Configuration', $operation, $featureKey)`
- Return true if allowed, false otherwise

#### Zed Layer - ACL Integration

**File**: `src/Spryker/Zed/Configuration/Communication/Plugin/Acl/ConfigurationAclInstallerPlugin.php`
**Purpose**: Install default ACL permissions
**Requirements**:
- Implement `AclInstallerPluginInterface`
- Create roles:
  - `ConfigurationAdmin` - Full read/write access to all configuration
  - `ConfigurationViewer` - Read-only access to all configuration
- Create rules:
  - `ConfigurationAdmin` - Allow bundle=Configuration, controller=*, action=*
  - `ConfigurationViewer` - Allow bundle=Configuration, controller=List, action=* (read-only)
- Assign to groups during installation

#### Zed Layer - Controller Permission Checks

**File**: `src/Spryker/Zed/Configuration/Communication/Controller/EditController.php` (update)
**Update Requirements**:
- Before displaying edit form: call `ConfigurationFacade->checkConfigurationAccess($user, $featureKey, 'write')`
- If permission denied: redirect to access denied page
- If only read permission: display form as read-only (disable submit button)

**File**: `src/Spryker/Zed/Configuration/Communication/Controller/ListController.php` (update)
**Update Requirements**:
- Filter configuration list by user permissions
- Only show features/groups where user has read or write permission
- Use `ConfigurationFacade->checkConfigurationAccess()` for each feature

#### Zed Layer - Permission Management UI

**File**: `src/Spryker/Zed/Configuration/Communication/Controller/PermissionController.php`
**Purpose**: Permission management page
**Requirements**:
- `indexAction()` - Display permission assignment form
- `saveAction(Request $request)` - AJAX endpoint to save permissions
- Load available roles from `AclFacade->getAllRoles()`
- Load configuration groups from `ConfigurationFacade->getConfigurationSettings()`
- Assign permissions using `AclFacade->addRule()`

**File**: `src/Spryker/Zed/Configuration/Communication/Form/ConfigurationPermissionForm.php`
**Purpose**: Permission assignment form
**Requirements**:
- Field: `groupKey` (hidden)
- Field: `roleId` (choice dropdown from ACL roles)
- Field: `permission` (choice: none/read/write)

**File**: `src/Spryker/Zed/Configuration/Presentation/Permission/index.twig`
**Purpose**: Permission management page
**Requirements**:
- Display configuration groups in table
- For each group: show role assignments and permission levels
- Include form to assign/revoke permissions
- Save via AJAX

### Testing

**Test File**: `tests/SprykerTest/Zed/Configuration/Business/Permission/ConfigurationPermissionCheckerTest.php`
**Test Methods**:
- `testGivenUserWithWritePermissionWhenCheckAccessThenReturnsTrue()`
- `testGivenUserWithoutPermissionWhenCheckAccessThenReturnsFalse()`
- `testGivenUserWithReadOnlyWhenCheckWriteAccessThenReturnsFalse()`

**Test File**: `tests/SprykerTest/Zed/Configuration/Presentation/ConfigurationPermissionCest.php`
**Test Methods**:
- `testGivenUserWithoutReadPermissionWhenNavigateToListThenGroupHidden()`
- `testGivenUserWithReadOnlyWhenNavigateToEditThenFormIsReadOnly()`
- `testGivenUserWithoutWritePermissionWhenSubmitFormThenReturns403Forbidden()`

### Commands to Run

```bash
# Install ACL permissions
docker/sdk cli console setup:install

# Run security tests
docker/sdk testing codecept run -c codeception.yml Functional -g ConfigurationSecurity
```

---

## [US-010]: Configuration Import/Export

**Priority**: Should Have

### Acceptance Criteria

**AC 10.1**: Export configuration values to JSON file
**AC 10.2**: Import configuration values from JSON file
**AC 10.3**: Handle import errors with rollback

### Files to Create

#### Zed Layer - Export

**File**: `src/Spryker/Zed/Configuration/Business/Export/ConfigurationExporter.php`
**Purpose**: Export configuration to JSON
**Requirements**:
- Implement `ConfigurationExporterInterface`
- Method: `exportConfiguration(ConfigurationExportCriteriaTransfer $criteriaTransfer): ConfigurationExportTransfer`
- Query values from `ConfigurationRepository->getConfigurationValuesForExport()`
- Filter by criteria (features, scopes)
- Transform to `ConfigurationExportTransfer` with JSON-serializable structure
- Exclude secret values (replace with placeholder `'***SECRET***'`)
- Performance target: <3s for 50 settings

**File**: `src/Spryker/Zed/Configuration/Communication/Controller/ExportController.php`
**Purpose**: Export UI
**Requirements**:
- `exportAction(Request $request)` - Display export criteria form
- On POST: call `ConfigurationFacade->exportConfiguration()`
- Generate JSON file for download
- Filename format: `configuration-export-{timestamp}.json`

**File**: `src/Spryker/Zed/Configuration/Communication/Form/ConfigurationExportForm.php`
**Purpose**: Export criteria form
**Requirements**:
- Field: `features` (choice multiple - select features to export)
- Field: `scopes` (choice multiple - select scopes to export)
- Field: `includeDefaults` (checkbox - include settings using default values)

**File**: `src/Spryker/Zed/Configuration/Presentation/Export/export.twig`
**Purpose**: Export page
**Requirements**:
- Display export criteria form
- Submit generates JSON download

#### Zed Layer - Import

**File**: `src/Spryker/Zed/Configuration/Business/Import/ConfigurationImporter.php`
**Purpose**: Import configuration from JSON
**Requirements**:
- Implement `ConfigurationImporterInterface`
- Method: `importConfiguration(ConfigurationImportTransfer $importTransfer): ConfigurationImportResponseTransfer`
- Parse JSON structure
- Validate all values using `ConfigurationValueValidator`
- If any validation fails: return errors, do NOT apply (all-or-nothing)
- If all valid: begin database transaction
- Save all values using `ConfigurationValueWriter`
- Create audit log entries for each change
- Commit transaction
- Performance target: <10s for 50 settings
- Return import summary (imported/skipped/updated/created counts)

**File**: `src/Spryker/Zed/Configuration/Communication/Controller/ImportController.php`
**Purpose**: Import UI
**Requirements**:
- `uploadAction(Request $request)` - Display file upload form
- On POST: parse JSON, validate, display preview
- `confirmAction(Request $request)` - Display changes summary, confirm import
- On POST confirm: call `ConfigurationFacade->importConfiguration()`
- Display import results (success/error counts)

**File**: `src/Spryker/Zed/Configuration/Communication/Form/ConfigurationImportForm.php`
**Purpose**: Import upload form
**Requirements**:
- Field: `file` (file upload - accept .json)
- Field: `dryRun` (checkbox - preview mode without applying)
- Validate JSON structure on upload

**File**: `src/Spryker/Zed/Configuration/Presentation/Import/upload.twig`
**Purpose**: Import upload page
**Requirements**:
- Display file upload form
- Submit shows preview page

**File**: `src/Spryker/Zed/Configuration/Presentation/Import/confirm.twig`
**Purpose**: Import confirmation page
**Requirements**:
- Display changes summary (new values, updated values, validation errors)
- Confirm button to apply import
- Cancel button to abort

#### Zed Layer - Console Commands

**File**: `src/Spryker/Zed/Configuration/Communication/Console/ConfigurationExportConsole.php`
**Purpose**: Export via CLI
**Requirements**:
- Command name: `configuration:export`
- Argument: `outputFile` (path to JSON export file)
- Options: `--features`, `--scopes`, `--pretty` / `-p` (pretty-print JSON)
- Call `ConfigurationFacade->exportConfiguration()`
- Write JSON to file

**File**: `src/Spryker/Zed/Configuration/Communication/Console/ConfigurationImportConsole.php`
**Purpose**: Import via CLI
**Requirements**:
- Command name: `configuration:import`
- Argument: `inputFile` (path to JSON import file)
- Options: `--dry-run` / `-d` (validate without applying), `--force` / `-f` (skip confirmation)
- Call `ConfigurationFacade->importConfiguration()`
- Display import results

### Testing

**Test File**: `tests/SprykerTest/Zed/Configuration/Business/Export/ConfigurationExporterTest.php`
**Test Methods**:
- `testGiven50SettingsWhenExportThenFileGeneratedWithin3Seconds()`
- `testGivenSecretValueWhenExportThenReplacedWithPlaceholder()`

**Test File**: `tests/SprykerTest/Zed/Configuration/Business/Import/ConfigurationImporterTest.php`
**Test Methods**:
- `testGivenValidJSONWhenImportThenAllSettingsImportedWithin10Seconds()`
- `testGivenInvalidValueWhenImportThenNoSettingsImportedAndErrorsReturned()`
- `testGivenDatabaseErrorDuringImportWhenRollbackThenNoPartialImport()`

### Commands to Run

```bash
# Export configuration
docker/sdk cli console configuration:export config-export.json --pretty

# Import configuration (dry-run first)
docker/sdk cli console configuration:import config-export.json --dry-run
docker/sdk cli console configuration:import config-export.json

# Run import/export tests
docker/sdk testing codecept run -c codeception.yml Functional ConfigurationImporterTest
```

---

## Path Validation Checklist

All file paths in this planning file have been validated:

- ✅ All paths are project-relative (start from project root)
- ✅ No absolute file system paths (`/Users/...`, `C:\...`)
- ✅ No relative path segments (`../`, `./`)
- ✅ No class names only (full file paths provided)
- ✅ All paths use forward slashes `/`
- ✅ Paths follow Spryker directory conventions (`src/{Org}/{Module}/...`)

---

## Implementation Order Recommendation

1. **US-001** (Foundation) - Schema definition and YAML parsing
2. **US-003** (Core) - Cache management, value reader/writer, Client layer
3. **US-004** (Validation) - Validators before UI
4. **US-007** (API) - Runtime access API
5. **US-008** (Scopes) - Custom scope support
6. **US-002** (UI) - Backoffice UI after backend ready
7. **US-005** (Security) - Secret management
8. **US-006** (Audit) - Audit logging
9. **US-009** (Permissions) - ACL integration
10. **US-010** (Import/Export) - Nice-to-have features

---

## Post-Implementation Checklist

After completing all user stories:

- [ ] All quality gates pass (PHPStan, tests, architecture validation)
- [ ] Documentation updated in [src/Spryker/Configuration/resources/docs/](src/Spryker/Configuration/resources/docs/)
- [ ] Console commands registered in `ConsoleDependencyProvider`
- [ ] Publisher plugin registered in `PublisherDependencyProvider`
- [ ] Installer plugin registered in `InstallerDependencyProvider`
- [ ] ACL plugin registered in `AclDependencyProvider`
- [ ] Navigation items added to Zed navigation (`navigation.xml`)
- [ ] Example YAML schemas created in documentation
- [ ] Performance benchmarks verified (all NFRs met)
- [ ] Security scan passed (no secrets in logs/storage)
- [ ] Integration guide written for module adoption

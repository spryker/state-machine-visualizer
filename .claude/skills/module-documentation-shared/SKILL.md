---
name: module-documentation-shared
description: Use when documenting Spryker Shared layer - transfer definitions and constants used across all layers
---

# Spryker Shared Layer Documentation

## Overview

Document the Shared layer (transfer definitions and constants) used across all application layers.

**Core principle**: Document every transfer property, every constant. This is the data contract.

## Output

Create `SHARED.md` in `src/{OrganizationName}/{ModuleName}/resources/docs/SHARED.md`

## Documentation Checklist

### 1. Configuration ({Module}Config.php)

Check: `src/{OrganizationName}/{Module}/src/Spryker/Shared/{Module}/{Module}Config.php`

**If exists**:
- [ ] List all public methods with signatures and return types
- [ ] List all constants
- [ ] Note that this config is available to ALL layers

**Table format**:
```markdown
## Configuration

**Location**: `src/Spryker/Shared/{Module}/{Module}Config.php`

**Note**: Shared config is available to ALL layers (Zed, Yves, Client, Glue, Service)

### Public Methods

| Method Name | Return Type | Description |
|-------------|-------------|-------------|
| isFooEnabled() | bool | Returns whether foo feature is enabled. Default: false |

### Public Constants

| Constant | Type | Value | Purpose |
|----------|------|-------|---------|
| SESSION_KEY_FOO | string | 'foo' | Session key for foo data |
```

### 2. Constants ({Module}Constants.php)

Check: `src/{OrganizationName}/{Module}/src/Spryker/Shared/{Module}/{Module}Constants.php`

**If exists**:
- [ ] List all constants with values and descriptions
- [ ] Note which are config keys vs business constants

**Format**:
```markdown
## Constants

**Location**: `src/Spryker/Shared/{Module}/{Module}Constants.php`

| Constant | Type | Value | Purpose |
|----------|------|-------|---------|
| FOO_PATTERN | string | 'FOO_PATTERN' | Pattern for foo matching |
| BASE_URL_FOO | string | 'FOO:BASE_URL' | Base URL config key for foo service |
| ERROR_CODE_FOO_INVALID | int | 5001 | Error code for foo validation failure |
```

### 3. Transfer Definitions

Check: `src/{OrganizationName}/{Module}/src/Spryker/Shared/{Module}/Transfer/*.transfer.xml`

**Documentation requirements**:
- [ ] List ALL transfer XML files
- [ ] For EACH transfer definition: list transfer name and properties
- [ ] Include property types, required/optional, strict mode
- [ ] Note associations (references to other transfers)
- [ ] Group related transfers together

**Format**:
```markdown
## Transfer Definitions

**Location**: `src/Spryker/Shared/{Module}/Transfer/`

### foo.transfer.xml

#### FooTransfer

**Purpose**: Represents a foo entity

**Properties**:
- `idFoo` (int, optional) - Foo primary key
- `name` (string, required, strict) - Foo name, max 255 characters
- `description` (string, optional) - Foo description
- `status` (string, optional) - Foo status (active/inactive)
- `createdAt` (string, optional) - Creation timestamp
- `barTransfer` (BarTransfer, optional) - Associated bar entity

**Associations**:
- References `BarTransfer` from Bar module

#### FooResponseTransfer

**Purpose**: Response wrapper for foo operations

**Properties**:
- `isSuccess` (bool, required) - Operation success flag
- `fooTransfer` (FooTransfer, optional) - Foo entity on success
- `errors` (FooErrorTransfer[], optional, singular: error) - Validation errors

#### FooErrorTransfer

**Purpose**: Validation error message

**Properties**:
- `message` (string, optional) - Error message
- `parameters` (array, optional, singular: parameters) - Message parameters

#### FooCollectionTransfer

**Purpose**: Collection of foo entities with pagination

**Properties**:
- `foos` (FooTransfer[], optional, singular: foo) - Array of foo entities
- `pagination` (PaginationTransfer, optional) - Pagination metadata

#### FooCriteriaTransfer

**Purpose**: Search criteria for foo queries

**Properties**:
- `idFoo` (int, optional) - Filter by ID
- `fooReference` (string, optional) - Filter by reference
- `status` (string, optional) - Filter by status
- `withExpanders` (bool, optional) - Include expander plugins
```

### 4. Additional Transfer Files

**If multiple transfer files exist**:
- [ ] Document each file separately
- [ ] Group related transfers logically
- [ ] Note cross-module transfer extensions

**Format**:
```markdown
### bar-integration.transfer.xml

#### Extensions to BarTransfer (from Bar module)

**Properties added**:
- `fooData` (FooTransfer, optional) - Foo data embedded in bar
```

## Transfer Documentation Best Practices

### Property Documentation
- **Always include**: name, type, required/optional
- **Include when applicable**: strict mode, singular form for arrays, description
- **Note associations**: transfers from other modules

### Grouping Strategy
- **By purpose**: Request/Response pairs, Entity/Collection pairs, Criteria transfers
- **By module relationship**: Core transfers vs integration transfers

### Array Properties
```markdown
- `items` (ItemTransfer[], optional, singular: item) - Collection of items
```
Note the `singular` form for array properties.

### Strict Properties
```markdown
- `email` (string, required, strict) - Customer email, must be unique
```
Strict mode means the property MUST be set before using the transfer.

## Red Flags - You're Taking Shortcuts

- "Just listing transfer names" - Document ALL properties
- "Properties are obvious from names" - Document types and constraints
- "Skipping optional properties" - Document ALL properties
- "Constants file is self-documenting" - Add descriptions

## Verification Before Completion

- [ ] All transfer files documented
- [ ] All transfers within each file documented
- [ ] All properties listed with type and required/optional
- [ ] Associations noted
- [ ] Constants documented with purposes
- [ ] Config methods documented
- [ ] Related modules section added with cross-references

## The Bottom Line

**Transfers are the data contract.** Document every property, every constraint.

**Constants are the shared vocabulary.** Document every constant's purpose.

No shortcuts. Complete coverage.

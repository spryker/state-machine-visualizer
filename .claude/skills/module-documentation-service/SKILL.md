---
name: module-documentation-service
description: Use when documenting Spryker Service layer - stateless utility services used across all layers
---

# Spryker Service Layer Documentation

## Overview

Document the Service layer (stateless utility services) used by all application layers.

**Core principle**: Document every public method. Services must be stateless.

## Output

Create `SERVICE.md` in `src/{OrganizationName}/{ModuleName}/resources/docs/SERVICE.md`

## Documentation Checklist

### 1. Service ({Module}Service.php)

Check: `src/{OrganizationName}/{Module}/src/Spryker/Service/{Module}/{Module}Service.php`

**Documentation requirements**:
- [ ] List ALL public methods
- [ ] Describe what each method does
- [ ] Note that services are stateless
- [ ] Provide usage examples if complex

**Table format**:
```markdown
## Service

**Location**: `src/Spryker/Service/{Module}/{Module}Service.php`

**Note**: All service methods are stateless utilities.

| Method Name | Parameters | Return Type | Description |
|-------------|------------|-------------|-------------|
| formatFoo(string $foo) | string | string | Formats foo string according to locale. Example: "bar" → "BAR" |
| parseFoo(string $formatted) | string | array\|null | Parses formatted foo string. Returns null if invalid format. |
| generateFooKey(FooTransfer $foo) | FooTransfer | string | Generates unique MD5 hash key for foo based on properties. |
```

### 2. Configuration ({Module}Config.php)

Check: `src/{OrganizationName}/{Module}/src/Spryker/Service/{Module}/{Module}Config.php`

**If exists**:
- [ ] List all public methods
- [ ] List constants

**Table format**:
```markdown
## Configuration

**Location**: `src/Spryker/Service/{Module}/{Module}Config.php`

### Public Methods

| Method Name | Return Type | Description |
|-------------|-------------|-------------|
| getFooFormat() | string | Returns format pattern for foo. Default: '%s' |
| getFooWhitelistedFields() | array\<string\> | Returns fields to include in foo key generation |
```

### 3. Dependency Provider ({Module}DependencyProvider.php)

Check: `src/{OrganizationName}/{Module}/src/Spryker/Service/{Module}/{Module}DependencyProvider.php`

**If exists**:
- [ ] List service dependencies
- [ ] List constants

**Table format**:
```markdown
## Dependency Provider

**Location**: `src/Spryker/Service/{Module}/{Module}DependencyProvider.php`

### Dependencies

| Constant | Service | Purpose |
|----------|---------|---------|
| SERVICE_ENCODING | UtilEncodingService | JSON encoding for foo operations |
| SERVICE_TEXT | UtilTextService | Text manipulation utilities |
```

### 4. Service Models/Utilities

Check: `src/{OrganizationName}/{Module}/src/Spryker/Service/{Module}/Model/` or similar

**If exists**:
- [ ] List utility classes
- [ ] Brief description of each
- [ ] Note if used by service facade

**Format**:
```markdown
## Service Models

**Location**: `src/Spryker/Service/{Module}/Model/`

| Class Name | Responsibility | Used By |
|------------|----------------|---------|
| FooFormatter | Formats foo strings according to patterns | {Module}Service::formatFoo() |
| FooParser | Parses and validates foo strings | {Module}Service::parseFoo() |
| FooKeyGenerator | Generates unique keys from foo data | {Module}Service::generateFooKey() |
```

## Key Characteristics of Services

### Stateless Requirement
- **MUST be stateless**: No instance variables that change state
- **Pure functions**: Same input → same output
- **No side effects**: No database, no filesystem, no external calls
- **Thread-safe**: Can be called concurrently

### Typical Service Operations
- String formatting/parsing
- Hash generation
- Data validation
- Encoding/decoding
- Mathematical calculations
- Key generation

### What Services Should NOT Do
- Database operations (use Repository/EntityManager)
- HTTP requests (use Client)
- Session management (use Client)
- Business logic with state (use Business layer)

## Documentation Template

```markdown
# {Module} Service Layer

## Overview

[Brief description of what utilities this service provides]

## Service

**Location**: `src/Spryker/Service/{Module}/{Module}Service.php`

**Stateless Utility Service** - All methods are pure functions with no side effects.

### Methods

| Method Name | Parameters | Return Type | Description |
|-------------|------------|-------------|-------------|
| [method] | [params] | [return] | [description] |

## Configuration

[If exists]

## Dependencies

[If exists]

## Service Models

[If exists]
```

## Red Flags - You're Taking Shortcuts

- "Service is simple, description enough" - Document ALL public methods
- "Just utility functions" - Still document parameters and returns
- "Stateless is obvious" - Explicitly note stateless requirement
- "No dependencies means skip section" - Note if no dependencies exist

## Verification Before Completion

- [ ] All public service methods documented
- [ ] Stateless nature noted
- [ ] Configuration documented if exists
- [ ] Dependencies documented if exist
- [ ] Service models/utilities listed if exist
- [ ] Related modules section added with cross-references

## The Bottom Line

**Services are stateless utilities.** Document every public method.

Simple doesn't mean skip documentation. Complete coverage.

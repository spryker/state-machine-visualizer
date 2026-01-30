---
name: module-documentation-client
description: Use when documenting Spryker Client layer - frontend API client for session and Zed communication
---

# Spryker Client Layer Documentation

## Overview

Document the Client layer (frontend API for customer operations, session management, and Zed communication) with complete method-level detail.

**Core principle**: Document every public method in the Client class. This is the frontend's API.

## Output

Create `CLIENT.md` in `src/{OrganizationName}/{ModuleName}/resources/docs/CLIENT.md`

## Documentation Checklist

### 1. Client ({Module}Client.php)

Check: `src/{OrganizationName}/{Module}/src/Spryker/Client/{Module}/{Module}Client.php`

**Documentation requirements**:
- [ ] List ALL public methods
- [ ] Describe what each method does
- [ ] Note session/storage interactions
- [ ] Group methods by category (management, session, etc.)

**Table format**:
```markdown
## Client

**Location**: `src/{OrganizationName}/Client/{Module}/{Module}Client.php`

**Examples:**
- `src/Spryker/Client/Cart/CartClient.php`
- `src/SprykerShop/Client/ShopUi/ShopUiClient.php`

### Data Management Methods

| Method Name | Parameters | Return Type | Description |
|-------------|------------|-------------|-------------|
| getFoo(int $idFoo) | int | FooTransfer\|null | Retrieves foo from Zed. Returns null if not found. |
| createFoo(FooTransfer $foo) | FooTransfer | FooResponseTransfer | Creates foo via Zed gateway. Returns response with success/error. |

### Session Management Methods

| Method Name | Parameters | Return Type | Description |
|-------------|------------|-------------|-------------|
| getFooFromSession() | - | FooTransfer\|null | Retrieves foo from session. Returns null if not in session. |
| setFooInSession(FooTransfer $foo) | FooTransfer | void | Stores foo in session. |
```

### 2. Configuration ({Module}Config.php)

Check: `src/{OrganizationName}/{Module}/src/Spryker/Client/{Module}/{Module}Config.php`

**If exists**:
- [ ] List all public methods with signatures and return types
- [ ] For each method: describe what it configures and default values
- [ ] List all constants

**Table format**:
```markdown
## Configuration

**Location**: `src/Spryker/Client/{Module}/{Module}Config.php`

### Public Methods

| Method Name | Return Type | Description |
|-------------|-------------|-------------|
| getFooPattern() | string | Returns secured pattern for foo access |
```

### 3. Dependency Provider ({Module}DependencyProvider.php)

Check: `src/{OrganizationName}/{Module}/src/Spryker/Client/{Module}/{Module}DependencyProvider.php`

**If exists**:
- [ ] List service dependencies (Session, ZedRequest, etc.)
- [ ] List plugin dependencies
- [ ] Document constants

**Table format**:
```markdown
## Dependency Provider

**Location**: `src/Spryker/Client/{Module}/{Module}DependencyProvider.php`

### Service Dependencies

| Constant | Value | Purpose |
|----------|-------|---------|
| SERVICE_SESSION | 'session service' | Session client for data storage |
| SERVICE_ZED | 'zed service' | Zed request client for gateway communication |

### Plugin Dependencies

| Constant | Plugin Interface | Purpose |
|----------|------------------|---------|
| PLUGINS_FOO_EXPANDER | FooExpanderPluginInterface[] | Executed when retrieving foo |
```

### 4. Plugins Provided to Other Modules

Check: `src/{OrganizationName}/{Module}/src/Spryker/Client/{Module}/Plugin/`

**If exists**:
- [ ] Group by target module
- [ ] For each plugin: interface, methods, description, registration

**Table format**:
```markdown
## Plugins Provided to Other Modules

**Location**: `src/Spryker/Client/{Module}/Plugin/`

| Plugin Class | Target Module | Purpose |
|--------------|---------------|---------|
| FooSessionRefreshPlugin | SessionValidation | Refreshes foo data on session validation |
```

## Red Flags - You're Taking Shortcuts

- "Client is just a pass-through" - Document ALL public methods
- "Session methods are obvious" - Document what goes in/out of session
- "Only facade matters" - Client IS the frontend facade

## Verification Before Completion

- [ ] All public Client methods documented
- [ ] Methods grouped by category
- [ ] Session interactions noted
- [ ] Configuration and dependencies documented
- [ ] Related modules section added with cross-references

## The Bottom Line

**The Client class is the frontend's API.** Document every public method.

No shortcuts.

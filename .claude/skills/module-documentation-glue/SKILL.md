---
name: module-documentation-glue
description: Use when documenting Spryker Glue layer - REST API resource controllers and processors
---

# Spryker Glue Layer Documentation

## Overview

Document the Glue layer (REST API) with complete method-level detail for resource controllers and processors.

**Core principle**: Document API endpoints, request/response formats, and business logic processors.

## Output

Create `GLUE.md` in `src/{OrganizationName}/{ModuleName}/resources/docs/GLUE.md`

## Documentation Checklist

### 1. Resource Controllers

Check: `src/{OrganizationName}/{Module}/src/Spryker/Glue/{Module}/Controller/`

**If exists**:
- [ ] List all resource controller classes
- [ ] For each controller: list public action methods
- [ ] Note HTTP methods and routes
- [ ] Describe request/response format

**Table format**:
```markdown
## Resource Controllers

**Location**: `src/Spryker/Glue/{Module}/Controller/`

| Controller | Action | HTTP Method | Route Pattern | Request | Response | Description |
|------------|--------|-------------|---------------|---------|----------|-------------|
| FoosResourceController | getAction() | GET | /foos/{id} | - | FooRestAttributesTransfer | Retrieves foo by ID. Returns 404 if not found. |
| FoosResourceController | postAction() | POST | /foos | FooRestAttributesTransfer | FooRestAttributesTransfer | Creates new foo. Validates data. |
| FoosResourceController | patchAction() | PATCH | /foos/{id} | FooRestAttributesTransfer | FooRestAttributesTransfer | Updates foo data. Validates permissions. |
| FoosResourceController | deleteAction() | DELETE | /foos/{id} | - | void | Deletes foo. Returns 204 on success. |
```

### 2. Plugins Provided to Other Modules

Check: `src/{OrganizationName}/{Module}/src/Spryker/Glue/{Module}/Plugin/`

**If exists**:
- [ ] Group by target module
- [ ] For each plugin: interface, methods, description, registration

**Table format**:
```markdown
## Plugins Provided to Other Modules

**Location**: `src/Spryker/Glue/{Module}/Plugin/`

### For GlueApplication Module

| Plugin Class | Interface | Description | Registration |
|--------------|-----------|-------------|--------------|
| FoosResourceRoutePlugin | ResourceRoutePluginInterface | Registers /foos resource with GET, POST, PATCH, DELETE | GlueApplicationDependencyProvider::getResourceRoutePlugins() |

### For Other Modules

| Plugin Class | Interface | Description | Registration |
|--------------|-----------|-------------|--------------|
| FooExpanderPlugin | BarExpanderPluginInterface | Expands bar response with foo data | BarDependencyProvider::getBarExpanderPlugins() |
```

### 3. Processors

Check: `src/{OrganizationName}/{Module}/src/Spryker/Glue/{Module}/Processor/`

**If exists**:
- [ ] List processor classes (business logic for Glue)
- [ ] Brief description of responsibilities
- [ ] Note pattern (Reader/Writer/Mapper)

**Format**:
```markdown
## Processors

**Location**: `src/Spryker/Glue/{Module}/Processor/`

| Processor Class | Responsibility | Pattern |
|----------------|----------------|---------|
| FooReader | Handles reading foo data from backend | Reader |
| FooWriter | Handles creating/updating foo data | Writer |
| FooMapper | Maps between REST attributes and transfer objects | Mapper |
| FooValidator | Validates REST request data | Validator |
```

### 4. Configuration ({Module}Config.php)

Check: `src/{OrganizationName}/{Module}/src/Spryker/Glue/{Module}/{Module}Config.php`

**If exists**:
- [ ] List public methods
- [ ] List constants (resource names, controller mappings)

**Table format**:
```markdown
## Configuration

**Location**: `src/Spryker/Glue/{Module}/{Module}Config.php`

### Public Constants

| Constant | Type | Value | Description |
|----------|------|-------|-------------|
| RESOURCE_FOOS | string | 'foos' | REST resource name |
| CONTROLLER_RESOURCE_FOOS | string | 'foos-resource' | Controller identifier |
```

### 5. Dependency Provider ({Module}DependencyProvider.php)

Check: `src/{OrganizationName}/{Module}/src/Spryker/Glue/{Module}/{Module}DependencyProvider.php`

**If exists**:
- [ ] List dependencies (facades, clients)
- [ ] List plugin stacks

**Table format**:
```markdown
## Dependency Provider

**Location**: `src/Spryker/Glue/{Module}/{Module}DependencyProvider.php`

### Dependencies

| Constant | Purpose |
|----------|---------|
| FACADE_FOO | FooFacade for business operations |
| CLIENT_FOO | FooClient for data retrieval |

### Plugin Stacks

| Constant | Plugin Interface | Purpose |
|----------|------------------|---------|
| PLUGINS_FOO_EXPANDER | FooExpanderPluginInterface[] | Expands foo REST response |
```

## Red Flags - You're Taking Shortcuts

- "Just REST endpoints" - Document processors, mappers, validators too
- "HTTP methods are obvious" - Document request/response formats
- "Skipping plugin registration" - Registration info is critical

## Verification Before Completion

- [ ] All REST endpoints documented with HTTP methods
- [ ] Request/response formats specified
- [ ] Processors documented with responsibilities
- [ ] Plugin registration points noted
- [ ] Related modules section added with cross-references

## The Bottom Line

**Document the complete REST API surface.** Endpoints, formats, processors.

No shortcuts.

---
name: module-documentation-zed
description: Use when documenting Spryker Zed layer - backend business logic, controllers, persistence, and presentation
---

# Spryker Zed Layer Documentation

## Overview

Document the Zed layer (backend business logic and administration) with complete method-level detail for all components.

**Core principle**: Document every public method, every plugin, every configuration option. No shortcuts under pressure.

## Output

Create `ZED.md` in `src/{OrganizationName}/{ModuleName}/resources/docs/ZED.md`

## Documentation Checklist

### 1. Configuration ({Module}Config.php)

Check: `src/{OrganizationName}/{Module}/src/Spryker/Zed/{Module}/{Module}Config.php`

**If exists**:
- [ ] List all public methods with signatures and return types
- [ ] For each method: describe what it configures and default values
- [ ] List all constants with types, values, and descriptions
- [ ] Note environment variables used (if any)

**Table format**:
```markdown
## Configuration

**Location**: `src/Spryker/Zed/{Module}/{Module}Config.php`

### Public Methods

| Method Name | Return Type | Description |
|-------------|-------------|-------------|
| getFoo() | string | Returns foo configuration. Default: 'bar' |
| getBar() | int | Returns bar configuration from environment variable BAR_CONFIG. Default: 10 |

### Public Constants

| Constant | Type | Value | Description |
|----------|------|-------|-------------|
| ERROR_CODE_INVALID | int | 4001 | Error code for validation failure |
```

### 2. Dependency Provider ({Module}DependencyProvider.php)

Check: `src/{OrganizationName}/{Module}/src/Spryker/Zed/{Module}/{Module}DependencyProvider.php`

**If exists**:
- [ ] List ALL protected methods (both `get*()` and `provide*()` methods)
- [ ] For each method: describe what dependency it provides
- [ ] List ALL constants that define dependency keys
- [ ] Document ALL plugin stacks with their purpose
- [ ] Create "Dependency Injection Points" table

**Table format**:
```markdown
## Dependency Provider

**Location**: `src/Spryker/Zed/{Module}/{Module}DependencyProvider.php`

### Dependency Injection Points

| Method Name | Return Type | Purpose | Required |
|-------------|-------------|---------|----------|
| getFooFacade() | FooFacadeInterface | Access to foo operations | Yes |
| getBarPlugins() | array<BarPluginInterface> | Plugins to extend bar | No |

### Constants

| Constant | Value | Purpose |
|----------|-------|---------|
| FACADE_FOO | 'FACADE_FOO' | Dependency key for FooFacade |
| PLUGINS_BAR | 'PLUGINS_BAR' | Dependency key for bar plugins |
```

### 3. Business Layer - Facade

Check: `src/{OrganizationName}/{Module}/src/Spryker/Zed/{Module}/Business/{Module}Facade.php`

**Documentation requirements**:
- [ ] List ALL public methods (these are the module's public API)
- [ ] Include `@param` and `@return` types
- [ ] Describe what each method does (read implementation if needed)
- [ ] Note which methods are deprecated (if any)

**Table format**:
```markdown
## Business Layer

### Facade

**Location**: `src/Spryker/Zed/{Module}/Business/{Module}Facade.php`

| Method Name | Parameters | Return Type | Description |
|-------------|------------|-------------|-------------|
| createFoo(FooTransfer $foo) | FooTransfer | FooResponseTransfer | Creates new foo. Validates data, triggers plugins. Returns response with success/error status. |
| updateFoo(FooTransfer $foo) | FooTransfer | FooResponseTransfer | Updates existing foo. Validates existence, triggers pre-update plugins, persists changes. |
```

### 4. Business Layer - Models

Check: `src/{OrganizationName}/{Module}/src/Spryker/Zed/{Module}/Business/Model/` or `Business/{Domain}/`

**If exists**:
- [ ] List all model classes (not full method tables, just class names)
- [ ] For each model: brief description of responsibility
- [ ] Note which interfaces they implement
- [ ] Note design patterns used (Reader/Writer, Command/Query, etc.)

**Format**:
```markdown
### Model Classes

**Location**: `src/Spryker/Zed/{Module}/Business/`

| Class Name | Responsibility | Implements | Pattern |
|------------|----------------|------------|---------|
| FooWriter | Persists foo data to database | FooWriterInterface | Writer |
| FooReader | Retrieves foo data from database | FooReaderInterface | Reader |
| FooValidator | Validates foo data before persistence | FooValidatorInterface | Validator |
```

### 5. Communication Layer - Controllers

Check: `src/{OrganizationName}/{Module}/src/Spryker/Zed/{Module}/Communication/Controller/*Controller.php`

**If exists**:
- [ ] List all controller classes
- [ ] For each controller: list public `*Action()` methods
- [ ] Describe what each action does
- [ ] Note route pattern (if determinable from method name)

**Table format**:
```markdown
## Communication Layer

### Controllers

**Location**: `src/Spryker/Zed/{Module}/Communication/Controller/`

| Controller | Action Method | Route Pattern | Description |
|------------|---------------|---------------|-------------|
| IndexController | indexAction() | /{module}/ | Lists all items in data table |
| IndexController | addAction() | /{module}/add | Shows creation form |
| IndexController | editAction() | /{module}/edit | Shows edit form with validation |
```

### 6. Communication Layer - Plugins

Check: `src/{OrganizationName}/{Module}/src/Spryker/Zed/{Module}/Communication/Plugin/`

**CRITICAL**: This is plugins this module PROVIDES to OTHER modules, NOT plugins this module uses (those are in DependencyProvider).

**Structure**: `Communication/Plugin/{TargetModule}/{PluginName}.php`

**If exists**:
- [ ] Group plugins by target module (directory name)
- [ ] For each plugin: list class name, interface implemented, public methods
- [ ] Describe what the plugin does
- [ ] Note which module's DependencyProvider should register it

**Table format**:
```markdown
### Plugins Provided to Other Modules

**Location**: `src/Spryker/Zed/{Module}/Communication/Plugin/`

#### For {TargetModule} Module

| Plugin Class | Interface | Public Methods | Description | Registration |
|--------------|-----------|----------------|-------------|--------------|
| FooBarPlugin | BarPluginInterface | expand(BarTransfer): BarTransfer | Adds foo data to bar transfer | {TargetModule}DependencyProvider::getBarPlugins() |
```

### 7. Communication Layer - Forms

Check: `src/{OrganizationName}/{Module}/src/Spryker/Zed/{Module}/Communication/Form/`

**If exists**:
- [ ] List all form classes
- [ ] For each form: describe purpose and which controller uses it
- [ ] Note key fields (don't need full field list, just notable ones)

**Format**:
```markdown
### Forms

**Location**: `src/Spryker/Zed/{Module}/Communication/Form/`

| Form Class | Used By Controller | Purpose | Key Fields |
|------------|-------------------|---------|------------|
| FooForm | IndexController::addAction, editAction | Foo creation/editing | name, description, status |
```

### 8. Communication Layer - Tables

Check: `src/{OrganizationName}/{Module}/src/Spryker/Zed/{Module}/Communication/Table/`

**If exists**:
- [ ] List all table classes
- [ ] For each table: describe what data it displays and which controller uses it
- [ ] Note key columns

**Format**:
```markdown
### Tables

**Location**: `src/Spryker/Zed/{Module}/Communication/Table/`

| Table Class | Used By Controller | Purpose | Key Columns |
|-------------|-------------------|---------|-------------|
| FooTable | IndexController::indexAction | Lists all foos with pagination | ID, Name, Status, Created At |
```

### 9. Communication Layer - Console Commands

Check: `src/{OrganizationName}/{Module}/src/Spryker/Zed/{Module}/Communication/Console/`

**If exists**:
- [ ] List all console command classes
- [ ] For each command: show command name, arguments, options, description

**Format**:
```markdown
### Console Commands

**Location**: `src/Spryker/Zed/{Module}/Communication/Console/`

| Command Class | Command Name | Arguments | Options | Description |
|---------------|--------------|-----------|---------|-------------|
| FooProcessConsole | foo:process | type | --force / -f | Processes foo items by type |
```

### 10. Persistence Layer - Repository

Check: `src/{OrganizationName}/{Module}/src/Spryker/Zed/{Module}/Persistence/{Module}Repository.php`

**If exists**:
- [ ] List all public methods
- [ ] Describe what each query does
- [ ] Note performance considerations (if any)

**Table format**:
```markdown
## Persistence Layer

### Repository

**Location**: `src/Spryker/Zed/{Module}/Persistence/{Module}Repository.php`

| Method Name | Parameters | Return Type | Description |
|-------------|------------|-------------|-------------|
| findFooById(int $idFoo) | int | FooTransfer\|null | Finds foo by ID. Returns null if not found. |
| getFooCollection(FooCollectionTransfer) | FooCollectionTransfer | FooCollectionTransfer | Retrieves filtered foos with pagination |
```

### 11. Persistence Layer - Entity Manager

Check: `src/{OrganizationName}/{Module}/src/Spryker/Zed/{Module}/Persistence/{Module}EntityManager.php`

**If exists**:
- [ ] List all public methods
- [ ] Describe what each persistence operation does

**Table format**:
```markdown
### Entity Manager

**Location**: `src/Spryker/Zed/{Module}/Persistence/{Module}EntityManager.php`

| Method Name | Parameters | Return Type | Description |
|-------------|------------|-------------|-------------|
| saveFoo(FooTransfer $foo) | FooTransfer | FooTransfer | Creates or updates foo entity. Returns updated transfer with generated ID. |
| deleteFoo(int $idFoo) | int | void | Permanently deletes foo entity by ID. |
```

### 12. Persistence Layer - Query Container (Legacy)

Check: `src/{OrganizationName}/{Module}/src/Spryker/Zed/{Module}/Persistence/{Module}QueryContainer.php`

**If exists**:
- [ ] Note this is legacy pattern (pre-Repository/EntityManager)
- [ ] List public query methods
- [ ] Describe queries

### 13. Persistence Layer - Mapper

Check: `src/{OrganizationName}/{Module}/src/Spryker/Zed/{Module}/Persistence/Mapper/`

**If exists**:
- [ ] List all mapper classes
- [ ] Describe transformation direction (Entity→Transfer, Transfer→Entity, or both)

**Format**:
```markdown
### Mapper

**Location**: `src/Spryker/Zed/{Module}/Persistence/Mapper/`

| Mapper Class | Transformation | Description |
|--------------|----------------|-------------|
| FooMapper | Entity ↔ Transfer | Transforms between SpyFoo entity and FooTransfer |
```

### 14. Persistence Layer - Propel Schema

Check: `src/{OrganizationName}/{Module}/src/Spryker/Zed/{Module}/Persistence/Propel/Schema/*.schema.xml`

**If exists**:
- [ ] For EACH schema file, include major sections
- [ ] List tables defined/extended
- [ ] For each table: list columns with types and constraints
- [ ] Note foreign keys, indexes, behaviors
- [ ] Document event behaviors (which events are published)

**Format**:
```markdown
### Propel Schema

**Location**: `src/Spryker/Zed/{Module}/Persistence/Propel/Schema/`

#### spy_foo.schema.xml

**Tables Defined**: `spy_foo`

**Event Behaviors**:
```xml
<behavior name="event">
    <parameter name="spy_foo_created" column="*"/>
    <parameter name="spy_foo_updated" column="*"/>
</behavior>
```

**Columns** (spy_foo):

| Column | Type | Required | Default | Description |
|--------|------|----------|---------|-------------|
| id_foo | INTEGER | Yes | - | Primary key |
| name | VARCHAR(255) | Yes | - | Foo name |
| status | VARCHAR(50) | No | 'active' | Status |
```

### 15. Presentation Layer

Check: `src/{OrganizationName}/{Module}/src/Spryker/Zed/{Module}/Presentation/`

**Directory structure**: `Presentation/{Controller}/{action}.twig`

**If exists**:
- [ ] List all Twig templates grouped by controller
- [ ] For each template: describe what it renders
- [ ] Note which controller action uses it
- [ ] Document template inheritance (which layout/parent it extends)
- [ ] Note key variables available in template

**Table format**:
```markdown
## Presentation Layer

**Location**: `src/Spryker/Zed/{Module}/Presentation/`

| Template Path | Controller::Action | Purpose | Extends | Key Variables |
|---------------|-------------------|---------|---------|---------------|
| Index/index.twig | IndexController::indexAction | Foo list view with data table | @Gui/Layout/layout.twig | fooTable (GuiTable) |
| Index/add.twig | IndexController::addAction | Foo creation form | @Gui/Layout/layout.twig | form (FooForm) |
| Index/edit.twig | IndexController::editAction | Foo edit form | @Gui/Layout/layout.twig | form (FooForm), idFoo (int) |
```

## Red Flags - You're Taking Shortcuts

- "Status: Not implemented" without showing what you checked
- "I'll just note this component exists" without method tables
- "I'll skip the simple getter methods" - document ALL public methods
- "This looks like enough coverage" - coverage ≠ completeness

## Verification Before Completion

- [ ] All 15 checklist sections completed
- [ ] Method tables include: name, parameters, return type, description
- [ ] Plugin tables distinguish: used vs provided
- [ ] Config tables include: method name, return type, default values
- [ ] Propel schemas include: XML snippets, tables, columns, behaviors
- [ ] No section says "Status: Not implemented" without evidence
- [ ] Related modules section added with cross-references

## The Bottom Line

**Document everything.** Every public method, every plugin, every configuration option.

Follow the systematic verification checklist. Complete every item. No rationalizations.

---
name: module-documentation-yves
description: Use when documenting Spryker Yves layer - storefront frontend controllers, forms, and themes
---

# Spryker Yves Layer Documentation

## Overview

Document the Yves layer (storefront frontend) with complete method-level detail for all components.

**Core principle**: Document controllers, forms, themes, and plugins. No shortcuts.

## Output

Create `YVES.md` in `src/{OrganizationName}/{ModuleName}/resources/docs/YVES.md`

## Documentation Checklist

### 1. Configuration ({Module}Config.php)

Check: `src/{OrganizationName}/{Module}/src/Spryker/Yves/{Module}/{Module}Config.php`

**If exists**:
- [ ] List all public methods with signatures and return types
- [ ] For each method: describe what it configures and default values
- [ ] List all constants with types, values, and descriptions

**Table format**:
```markdown
## Configuration

**Location**: `src/Spryker/Yves/{Module}/{Module}Config.php`

### Public Methods

| Method Name | Return Type | Description |
|-------------|-------------|-------------|
| getFoo() | string | Returns foo configuration. Default: 'bar' |

### Public Constants

| Constant | Type | Value | Description |
|----------|------|-------|-------------|
| CONSTANT_NAME | string | 'value' | Description |
```

### 2. Dependency Provider ({Module}DependencyProvider.php)

Check: `src/{OrganizationName}/{Module}/src/Spryker/Yves/{Module}/{Module}DependencyProvider.php`

**If exists**:
- [ ] List ALL protected methods
- [ ] For each method: describe what dependency it provides
- [ ] List ALL constants that define dependency keys
- [ ] Document ALL plugin stacks

**Table format**:
```markdown
## Dependency Provider

**Location**: `src/Spryker/Yves/{Module}/{Module}DependencyProvider.php`

### Dependencies

| Constant | Service Name | Purpose |
|----------|--------------|---------|
| CLIENT_FOO | 'CLIENT_FOO' | FooClient for data operations |

### Plugin Stacks

| Method Name | Return Type | Purpose | Required |
|-------------|-------------|---------|----------|
| getFooPlugins() | array<FooPluginInterface> | Plugins to extend foo | No |
```

### 3. Controllers

Check: `src/{OrganizationName}/{Module}/src/Spryker/Yves/{Module}/Controller/`

**If exists**:
- [ ] List all controller classes
- [ ] For each controller: list public `*Action()` methods
- [ ] Describe what each action renders
- [ ] Note route pattern

**Table format**:
```markdown
## Controllers

**Location**: `src/Spryker/Yves/{Module}/Controller/`

| Controller | Action Method | Route Pattern | Description |
|------------|---------------|---------------|-------------|
| FooController | indexAction() | /foo | Foo overview page with list |
| FooController | detailAction() | /foo/{id} | Foo detail page |
| FooController | createAction() | /foo/create | Foo creation form |
```

### 4. Plugins Provided to Other Modules

Check: `src/{OrganizationName}/{Module}/src/Spryker/Yves/{Module}/Plugin/`

**If exists**:
- [ ] Group plugins by target module (directory name)
- [ ] For each plugin: list class name, interface implemented, public methods
- [ ] Describe what the plugin does
- [ ] Note which module's DependencyProvider should register it

**Table format**:
```markdown
## Plugins Provided to Other Modules

**Location**: `src/Spryker/Yves/{Module}/Plugin/`

### For {TargetModule} Module

| Plugin Class | Interface | Public Methods | Description | Registration |
|--------------|-----------|----------------|-------------|--------------|
| FooBarPlugin | BarPluginInterface | expand(BarTransfer): BarTransfer | Adds foo data to bar | {TargetModule}DependencyProvider::getBarPlugins() |
```

### 5. Forms

Check: `src/{OrganizationName}/{Module}/src/Spryker/Yves/{Module}/Form/`

**If exists**:
- [ ] List all form classes
- [ ] For each form: describe purpose and which controller uses it
- [ ] Note key fields

**Format**:
```markdown
## Forms

**Location**: `src/Spryker/Yves/{Module}/Form/`

| Form Class | Used By Controller | Purpose | Key Fields |
|------------|-------------------|---------|------------|
| FooForm | FooController::createAction | Foo creation | name, description, status |
```

### 6. Theme (Views and Components)

Check: `src/{OrganizationName}/{Module}/src/Spryker/Yves/{Module}/Theme/{ThemeName}/views/` and `components/`

**If exists**:
- [ ] List all view templates
- [ ] List all components
- [ ] For each: describe purpose and which controller uses it

**Format**:
```markdown
## Theme

**Location**: `src/Spryker/Yves/{Module}/Theme/{ThemeName}/`

### Views

| Template Path | Controller::Action | Purpose | Key Variables |
|---------------|-------------------|---------|---------------|
| foo/index.twig | FooController::indexAction | Foo list page | foos (array), pagination |
| foo/detail.twig | FooController::detailAction | Foo detail page | foo (FooTransfer) |

### Components

| Component Path | Purpose | Parameters |
|----------------|---------|------------|
| molecules/foo-card/foo-card.twig | Displays foo summary card | foo (FooTransfer), showActions (bool) |
| atoms/foo-status/foo-status.twig | Status badge for foo | status (string) |
```

## Red Flags - You're Taking Shortcuts

- "No controllers so layer is empty" - Document what exists (Config, Plugins, etc.)
- "I'll skip theme documentation" - Theme is critical for Yves
- "Controllers are self-explanatory" - Document ALL actions

## Verification Before Completion

- [ ] All checklist sections completed for existing components
- [ ] Controller tables include: name, action, route, description
- [ ] Theme section includes: views and components
- [ ] Plugin tables distinguish target modules
- [ ] Related modules section added with cross-references

## The Bottom Line

**Document everything.** Controllers, forms, themes, plugins.

No shortcuts. No rationalizations.

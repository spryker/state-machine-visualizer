---
applyTo: '**'
description: 'Instructions for AI to generate release tables for Spryker module releases'
---
# Release Table Generation Instructions

## Purpose

The release table indicates:
1. **Release type** for each changed module (major/minor/patch)
2. **Constraint Updates** - used to validate composer.json changes in Pull Requests

**Important:** The release table does NOT automatically change composer.json files. It serves as a validation preview.

## Output Format

```markdown
#### Release Table

   Module                | Release Type         | Constraint Updates         |
   :--------------------- | :------------------- | :------------------------- |
   ModuleName            | minor/major/patch    | DependencyModule: ^1.2.0   |
```

## Process

### 1. Identify Changed Modules
- List all modules with changes in `src/Spryker/`, `src/SprykerShop/`, `src/SprykerFeature/`
- **IGNORE all `src/Pyz/` changes** - no changelogs for project code
- Exclude tests, docs, tooling

### 2. Determine Release Type

#### MAJOR - Breaking Changes
- **Database:** Add/delete table/column, change column type, add/change unique index, change index name, lower field length
- **Storage:** Add key pattern requiring migration, remove/change existing key pattern
- **Search:** Remove document type, change schema properties
- **Module API (Facade/Client/Service):** Remove method, add required argument, add/remove strict types, rename/delete dependency provider methods, change config return value, change/delete transfers, change glossary keys
- **Plugin Interfaces:** Add/change method arguments (even optional), add method, change signature, break contract
- **HTTP/CLI API:** Change controller URL, change console command name, add mandatory console arguments, change controller return type, reduce controller data
- **Glue REST API:** Change/delete resource name/HTTP methods, add required request parameters, change/delete response parameters
- **Templates:** Remove/add required Twig arguments
- **Dependencies:** Add Spryker dependency requiring migration, increase to next major (`^5.0.0` → `^6.0.0`), remove major version support (`^1.0.0 || ^2.0.0` → `^2.0.0`)

#### MINOR - New Features
- **API:** Add method, add optional argument, make required argument optional, remove strict return type, expand controller data, add transfer properties, add optional console/Glue arguments
- **Internal API:** Change constructors/signatures, rename classes, change/delete repository methods, change/delete entity manager methods, change/delete factory methods
- **Dependencies:** Add 3rd party dependency, add Spryker dependency without migration, add major version support (`^5.0.0` → `^5.0.0 || ^6.0.0`)
- **Database/Search:** Add btree index, add optional storage key, add search document type

#### PATCH - Bug Fixes
- Bug fixes, refactoring, performance optimizations (all without API changes)
- Zed translations, databuilder properties

### 3. Determine Constraint Updates

## Understanding Constraints vs Versions

**Critical distinction:**
- **Constraint**: A rule for allowed versions (e.g., `^3.30.0` means "≥3.30.0 but <4.0.0")
- **Version**: A specific version (e.g., `3.30.0`)
- **Constraint Updates reflect changes to constraints, NOT versions**

## Constraint Update Rules

### When to List Constraint Updates

**Analyze Code Changes First:**
- Identify all public API changes (method signatures, new methods, interface changes)
- Find all modules that use these changes (search other diffs)
- List these as constraint updates

**ALWAYS list when composer.json changes:**
- The release table is a **preview** of composer.json changes
- Update the table **immediately** when a dependency changes
- The validator uses this to check composer.json accuracy
- If you don't list it, validation will fail


### Case 1: External Dependency (Not in Release Group)
**When:** Adding/updating a dependency that is NOT being released in the same PR

**Format:** `ModuleName: ^X.Y.Z` (with specific version constraint)

**Example:** `Kernel: ^3.30.0`

**Why specific version:** You almost always want to depend on a specific minimum version, not "latest". If you forget to list it, you risk releasing a version incompatible with the lowest possible version.

**Wrong:** `Kernel` (without version - this assumes it's in the release group)

### Case 2: Internal Dependency (In Release Group)
**When:** Adding/updating a dependency that IS being released in the same PR

**Format:** `ModuleName` (no version number)

**Example:** `Product` (when Product is also in the release table)

**Why no version:** The module is being released simultaneously, so the version isn't known yet.

### Case 3: Bump to New Minor
**When:** Increasing constraint to require a newer minor version

**Format:** `ModuleName: ^X.Y.0`

**Example:** `Gui: ^3.3.0` (was `^3.2.0`)

**Impact:** Causes **minor** release in the parent module

### Case 4: Bump to New Major
**When:** Increasing constraint to require a newer major version

**Format:** `ModuleName: ^X.0.0`

**Example:** `Gui: ^4.0.0` (was `^3.0.0`)

**Impact:** Causes **major** release in the parent module (discouraged - major cascade)

### When NOT to List Constraint Updates

**Do NOT list when:**
1. **No composer.json changes** - If you never change composer.json, never update constraints
2. **Removing a dependency** - Removed dependencies don't need constraint updates
3. **Adding major version support** - When expanding compatibility: `^2.0.0` → `^2.0.0 || ^3.0.0`
4. **Not using new features** - If the change doesn't actually require the new dependency version

## Examples

**Bug fix:**
```markdown
   Module                | Release Type         | Constraint Updates         |
   :--------------------- | :------------------- | :------------------------- |
   Product               | patch                |                            |
```

**New feature with external dependency:**
```markdown
   Module                | Release Type         | Constraint Updates         |
   :--------------------- | :------------------- | :------------------------- |
   Product               | minor                | Kernel: ^3.30.0            |
```

**Multiple modules in release group:**
```markdown
   Module                | Release Type         | Constraint Updates         |
   :--------------------- | :------------------- | :------------------------- |
   Product               | minor                | Category                   |
   Category              | minor                |                            |
   ProductCategory       | minor                | Product, Category          |
```

**Major cascade:**
```markdown
   Module                | Release Type         | Constraint Updates         |
   :--------------------- | :------------------- | :------------------------- |
   Kernel                | major                |                            |
   Product               | major                | Kernel: ^4.0.0             |
```

**Adding major version support (patch, no constraint listed):**
```markdown
   Module                | Release Type         | Constraint Updates         |
   :--------------------- | :------------------- | :------------------------- |
   Product               | patch                |                            |
```
*Note: `Kernel: ^3.0.0` → `Kernel: ^3.0.0 || ^4.0.0` in composer.json, but NOT in table*

## Important Workflow Notes

### Timing of Updates

1. **Update release table FIRST** when dependency changes
    - Table = preview of final composer updates
    - Prevents forgetting to update composer.json

2. **Update composer.json AFTER** table is updated
    - Align with Stream Architect/Tech Lead on timing
    - Package versions may change if other streams release features
    - Example: You release Product minor, another stream also releases Product feature → version changes

3. **composer.json must be accurate** when releasing
    - Validator checks against release table
    - Inaccurate constraints = failed validation

### Common Mistakes

❌ **Forgetting to list external dependency with version**
```markdown
   Module                | Release Type         | Constraint Updates         |
   :--------------------- | :------------------- | :------------------------- |
   ModuleA               | minor                | Kernel                     |
```
Should be: `Kernel: ^3.30.0` (unless Kernel is also in the release group)

❌ **Adding version for internal dependency**
```markdown
   Module                | Release Type         | Constraint Updates         |
   :--------------------- | :------------------- | :------------------------- |
   ModuleA               | minor                | Product: ^1.2.0            |
   Product               | minor                |                            |
```
Should be: `Product` (no version, it's in the same release)

❌ **Not updating table when composer.json changes**
- If you change composer.json, you MUST update the table
- Validator will fail otherwise

✅ **Correct: External dependency with version**
```markdown
   Module                | Release Type         | Constraint Updates         |
   :--------------------- | :------------------- | :------------------------- |
   ModuleA               | minor                | Kernel: ^3.30.0            |
```

✅ **Correct: Internal dependency without version**
```markdown
   Module                | Release Type         | Constraint Updates         |
   :--------------------- | :------------------- | :------------------------- |
   ModuleA               | minor                | Product                    |
   Product               | minor                |                            |
```

## Edge Cases

- **Removing 3rd party lib due to PHP conflict:** minor (not major)
- **Prefer-lowest adjustment within major:** patch or merge-only
- **Optional table/column, removing 3rd party dependency, mandatory Zed form fields:** manual evaluation needed

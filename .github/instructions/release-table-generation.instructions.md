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
**Important:** {OrganizationName} must be written only in case module does not belong to Spryker org.

## Output Format

```markdown
#### Release Table

Module                | Release Type         | Constraint Updates         |
   :--------------------- | :------------------- | :------------------------- |
   SomeModuleName            | minor                | SprykerShop.AnotherModuleFromCurrentReleaseGroup         |
   {OrganizationName}.AnotherModule         | minor                | OneMoreModuleFromCurrentReleaseGroup                      |
   {OrganizationName}.OneMoreModule         | minor                |                            |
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
- Small Bug fixes, refactoring, performance optimizations without significant code changes that may break extended code, like introducing new methods/variables or changing signature of protected methods.
- Zed translations, databuilder properties

## Constraint Update Rules

### When to List Constraint Updates

**MUST analyze BOTH code and composer.json:**

1. **Code Changes (PRIMARY SOURCE - Most Important):**
   - Check `use` statements in all diffs - if module B imports classes from module A, then A is a dependency
   - Look for interface implementations - if module B implements interfaces from module A, then A is a dependency
   - Check method calls - if module B calls Facade/Client methods from module A, then A is a dependency
   - Search ALL diffs in the release group to find cross-module usage
   - **Example:** If `ProductStorage.diff` has `use Spryker\Zed\Product\Business\ProductFacadeInterface`, then ProductStorage depends on Product

2. **composer.json Changes (Secondary validation):**
   - Check if module's composer.json has `require` entries for other modules in the release group
   - This confirms code-level dependencies

3. **Rule:** If module B uses module A (both in release group), then module A MUST be listed in module B's "Constraint Updates" column

### Example: Internal Dependency (In Release Group)
**When:** Adding/updating a dependency that IS being released in the same PR

**Format:** `{OrganizationName}.ModuleName` (no version number)

**Example:** `Product` (when Product is also in the release table)

**Why no version:** The module is being released simultaneously, so the version isn't known yet.

## Examples

**Bug fix:**
```markdown
   Module                | Release Type         | Constraint Updates         |
   :--------------------- | :------------------- | :------------------------- |
   {OrganizationName}.Product               | patch                |                            |
```

**Multiple modules in release group:**
```markdown
   Module                | Release Type         | Constraint Updates         |
   :--------------------- | :------------------- | :------------------------- |
   {OrganizationName}.Product               | minor                | {OrganizationName}.Category                   |
   {OrganizationName}.Category              | minor                |                            |
   {OrganizationName}.ProductCategory       | minor                | {OrganizationName}.Product, {OrganizationName}.Category          |
```

### Common Mistakes

**BAD: Adding version for internal dependency**
```markdown
   Module                | Release Type         | Constraint Updates         |
   :--------------------- | :------------------- | :------------------------- |
   {OrganizationName}.ModuleA               | minor                | Product: ^1.2.0            |
   {OrganizationName}.Product               | minor                |                            |
```
Should be: `Product` (no version, it's in the same release)

**CORRECT: Internal dependency without version**
```markdown
   Module                | Release Type         | Constraint Updates         |
   :--------------------- | :------------------- | :------------------------- |
   {OrganizationName}.ModuleA               | minor                | {OrganizationName}.Product                    |
   {OrganizationName}.Product               | minor                |                            |
```

## Edge Cases

- **Removing 3rd party lib due to PHP conflict:** minor (not major)
- **Prefer-lowest adjustment within major:** patch or merge-only
- **Optional table/column, removing 3rd party dependency, mandatory Zed form fields:** manual evaluation needed

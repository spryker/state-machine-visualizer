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

**For EACH module in the release group, use BOTH approaches below:**

1. **Approach 1: New Dependencies (Diff-Based Analysis)**
   - **CRITICAL: Only look at the specific module's own .diff file**
   - Check for NEW `use` statements (lines starting with `+use`) in the module's diff
   - If module X adds NEW imports of classes from module A, list module A (whether or not A is in the release group)
   - This captures new dependencies being added in this PR
   - **Example:** If `ProductStorage.diff` has `+use Spryker\Zed\Product\Business\ProductFacadeInterface` (NEW line), then Product goes in ProductStorage's "Constraint Updates" column
   - **Counter-example:** Do NOT analyze Product.diff to find what depends on Product (that's reverse direction)

2. **Approach 2: Pre-existing Dependencies (composer.json-Based Analysis)**
   - Check the module's FULL composer.json file (current version, not just diff)
   - Look in BOTH `require` AND `require-dev` sections for Spryker module dependencies
   - If module X already depends on module A (in composer.json), AND module A is in the release group, then list module A
   - This ensures version constraints get updated for modules released together
   - **Example:** If Store's composer.json has Currency, AND Currency is in the release table, then list Currency in Store's constraint updates

3. **Combined Rule:** For module X, list module A in X's "Constraint Updates" column if EITHER:
   - **NEW dependency:** X's .diff file contains NEW `+use` statements importing from module A, OR
   - **Pre-existing dependency:** X's composer.json contains module A (in `require` or `require-dev`) AND module A is in the release group

### Correct Analysis Process

For each module in the release table, perform BOTH steps:

**Step A: Check for NEW dependencies (diff-based)**
1. Open that module's .diff file (e.g., `diffs/Spryker/Store.diff`)
2. Search for NEW `use` statements (lines starting with `+use Spryker\`)
3. Extract the module names from those imports (e.g., `+use Spryker\Zed\Product\...` → Product)
4. Add all those modules to the constraint updates list

**Step B: Check for PRE-EXISTING dependencies (composer.json-based)**
1. Open that module's composer.json file (full current version)
2. Look at BOTH `require` AND `require-dev` sections for Spryker module dependencies
3. Cross-reference with the release table - if any are in the release group, add them to the constraint updates list
4. Combine with the list from Step A (remove duplicates)

**Important Rules:**
- **DO NOT** search other modules' diffs to see if they depend on this module (reverse direction)
- **DO NOT** confuse data property names (like "currencies" in YAML) with module dependencies (Currency module)
- **DO** include modules from Step A even if they're not in the release group (new dependencies)
- **DO** only include modules from Step B if they ARE in the release group (pre-existing dependencies)

### Key Principle: Dependency Direction

**Correct direction:** "Module X depends on Module Y" → Y appears in X's constraint updates row
**Wrong direction:** "Module Y depends on Module X" → This does NOT mean Y goes in X's constraint updates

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

## Dependency Direction Examples

### Example 1: Store Module with Pre-existing Dependencies

**Scenario:** Store module is being updated along with Container, Currency, Locale, and StoreContext modules.

**Given:**
- Release group contains: Store, Container, Currency, Locale, StoreContext
- Store's composer.json `require-dev` section contains:
  - `"spryker/container": "*"`
  - `"spryker/currency": "*"`
  - `"spryker/locale": "*"`
  - (StoreContext is NOT in Store's composer.json)
- Container's composer.json: does NOT depend on Store
- Currency's composer.json `require` section contains: `"spryker/store": "^1.19.0"`
- Locale's composer.json `require` section contains: `"spryker/store": "^1.19.0"`
- StoreContext's composer.json `require` section contains: `"spryker/store": "^1.25.0"`

**CORRECT Analysis:**
```markdown
   Module                | Release Type         | Constraint Updates         |
   :--------------------- | :------------------- | :------------------------- |
   Store                  | minor                | Container, Currency, Locale |
   Container              | minor                |                            |
   Currency               | minor                | Store                      |
   Locale                 | minor                | Store                      |
   StoreContext           | minor                | Store                      |
```

**Reasoning:**
- Store depends on Container, Currency, Locale (in require-dev) AND all three are in release group → list all three
- Store does NOT depend on StoreContext (not in composer.json) → do NOT list StoreContext
- Container does NOT depend on Store (not in composer.json) → empty constraint updates
- Currency depends on Store (in require) AND Store is in release group → Store in Currency's constraint updates
- Locale depends on Store (in require) AND Store is in release group → Store in Locale's constraint updates
- StoreContext depends on Store (in require) AND Store is in release group → Store in StoreContext's constraint updates

**WRONG Analysis (Including Non-Dependencies):**
```markdown
   Module                | Release Type         | Constraint Updates         |
   :--------------------- | :------------------- | :------------------------- |
   Store                  | minor                | Currency, Locale, StoreContext |
   Container              | minor                |                            |
   Currency               | minor                | Store                      |
   Locale                 | minor                | Store                      |
   StoreContext           | minor                | Store                      |
```

This is wrong because:
1. It's missing Container from Store's constraint updates (Container is in Store's require-dev)
2. It incorrectly includes StoreContext even though Store doesn't depend on it (not in composer.json)

**WRONG Analysis (Missing Pre-existing Dependencies):**
```markdown
   Module                | Release Type         | Constraint Updates         |
   :--------------------- | :------------------- | :------------------------- |
   Store                  | minor                |                            |
   Container              | minor                |                            |
   Currency               | minor                | Store                      |
   Locale                 | minor                | Store                      |
   StoreContext           | minor                | Store                      |
```

This is wrong because:
1. It misses ALL of Store's pre-existing dependencies on Container, Currency, and Locale
2. When modules are released together, their version constraints need to be updated

### Example 2: Module with BOTH New AND Pre-existing Dependencies

**Scenario:** ProductStorage module adds new Product usage AND already depends on Store which is being released.

**Given:**
- Release group contains: ProductStorage, Product, Store
- `diffs/Spryker/ProductStorage.diff` contains:
  - NEW: `+use Spryker\Zed\Product\Business\ProductFacadeInterface;` (new dependency)
- ProductStorage's composer.json `require` section contains:
  - `"spryker/store": "^1.0.0"` (pre-existing)
  - (Product is NOT yet in composer.json - new dependency being added)

**Analysis Process:**
- **Step A (diff-based):** ProductStorage.diff has NEW +use for Product → add Product to list
- **Step B (composer.json-based):** ProductStorage depends on Store, AND Store is in release group → add Store to list
- **Combined:** ProductStorage's constraint updates = Product, Store

**CORRECT Analysis:**
```markdown
   Module                | Release Type         | Constraint Updates         |
   :--------------------- | :------------------- | :------------------------- |
   ProductStorage         | minor                | Product, Store             |
   Product                | minor                |                            |
   Store                  | minor                |                            |
```

**Reasoning:**
- Product is included because of NEW code usage (Approach 1: diff-based)
- Store is included because it's a pre-existing dependency in release group (Approach 2: composer.json-based)
- Both approaches work together to create the complete list

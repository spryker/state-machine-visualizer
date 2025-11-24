---
applyTo: '**'
description: 'Style guide for writing Spryker module changelog entries'
---
# Changelog Writing Style Guide

## Language and Style Rules

### Language
- **American English spelling** only
  - behavior (not behaviour)
  - color (not colour)
  - analyze (not analyse)
  - license (not licence)
  - gray (not grey)

### Grammar and Tense
- **Simple past tense**, starting with verbs
  - GOOD: "Added new method"
  - GOOD: "Removed deprecated class"
  - BAD: "Add new method"
  - BAD: "Adding new method"

- **Passive voice**
  - GOOD: "Method was introduced"
  - BAD: "We introduced method"

- **No personal pronouns** (I, you, he, she, it, we)
  - GOOD: "The method was deprecated"
  - BAD: "We deprecated the method"

### Casing
- **Proper English casing** for regular text
- **Acronyms always uppercase**: HTML, JS, AJAX, REST, API, CSS, SCSS, SQL, PHP, CLI, HTTP, URL

## Format Requirements

### Section Headers
- Uppercase first letter(s)
- No colon at the end
- Followed by extra newline

```markdown
Breaking Changes

- Item here.

Improvements

- Item here.
```

### List Format
- Use `-` for all list items
- **One level only** (no nested lists)
- Each item is an **independent, complete sentence** with full stop
- **Maximum 2 lines** per change description
- Keep descriptions concise and clear

### Code References

Always use backticks for code elements:

#### Backend Code
- **Methods**: `ProductFacade::createProduct()`
  - Always include `()` suffix
  - Include class name with `::`

- **Classes**: `ProductValidator`
  - No namespace prefix for unique/clear names
  - Use `\` for namespace separator when needed
  - Never use leading `\` for FQCN

- **Interfaces**: `ProductFacadeInterface`

- **Properties**: `$productData`
  - Always include `$` prefix

- **Constants**: `ProductConfig::DEFAULT_LIMIT`

- **Transfers**: `ProductTransfer`
  - No "Transfer" suffix repetition
  - Just the class name

- **Transfer fields**: `ProductTransfer.idProduct`
  - Use dot notation

- **Database tables/fields**: `spy_product.is_active`
  - Use dot notation for fields

#### Frontend Code
- **Components**: `ajax-provider` molecule, `button` atom, `header` organism
  - Always specify component type (atom/molecule/organism)

- **Modifiers**: `--primary` modifier, `--large` size modifier

- **Mixins**: `border-radius` mixin, `flex-center` mixin

- **SASS variables**: `--primary-color`, `$base-font-size`

- **CSS classes**: `.js-form-validator`, `.is-active`

- **Data attributes**: `data-target`, `data-ajax-url`

- **Events**: `submit` event, `validation:complete` event

- **Methods**: `validateInput()`, `init()`, `destroy()`

- **Dependencies**: `closest-polyfill`, `lodash`, `typescript`

### Path References
- Use `/` for path separators
- Use `\` for namespace separators
- Never mix them

## Content Guidelines

### What to Include
- All changes affecting `src/Spryker/`, `src/SprykerShop/`, `src/SprykerFeature/` directories
- Changes requiring customer action
- Business logic modifications
- API additions/modifications/removals
- Performance improvements
- Security fixes
- Configuration changes
- Frontend component changes (atoms, molecules, organisms)
- Frontend dependency changes
- Global SASS variable/mixin changes
- CSS class changes that affect styling
- Frontend API method changes
- Data attribute changes
- Event system changes

### What to Exclude
- **All `src/Pyz/` changes** (project-level customizations)
- Internal Spryker-only changes (PHPStan updates, CI/CD)
- Test file changes
- Semantic changes with no customer value (typo fixes in docblocks)
- Documentation-only updates (unless they affect functionality)
- Code style/formatting changes
- Frontend build configuration changes (webpack, postcss) unless they affect functionality
- Internal SASS variable renaming (not globally exposed)
- Private/protected frontend method changes (unless they affect inheritance)

## Writing Examples

### Good Examples

```markdown
- Introduced `ProductFacade::validateProduct()` to enable product validation.
- Removed `spy_product.legacy_field` database field.
- Added `ajax-provider` molecule to enable AJAX requests.
- Deprecated `ProductFacade::oldMethod()`.
- Adjusted `ProductTransfer` to include new fields.
```

### Bad Examples

```markdown
- We added a new method for validation (personal pronoun)
- Add new method (wrong tense)
- Introduced ProductFacade::validateProduct (missing backticks)
- Introduced `ProductFacade::validateProduct` (missing parentheses)
- The new method `ProductFacade::validateProduct()` was added to the facade to enable comprehensive product validation including all edge cases and special scenarios (too long, > 2 lines)
```

## Sentence Structure

### For Additions
- "Introduced `X` to [purpose]."
- "Added `X` to [purpose]."
- "Introduced `X`."

### For Removals
- "Removed `X`."
- "Deleted `X`."

### For Changes
- "Adjusted `X` to [new behavior]."
- "Changed `X` from [old] to [new]."
- "Modified `X` behavior."

### For Fixes
- "Fixed `X` so that [correct behavior]."
- "Adjusted `X` to prevent [issue]."

### For Deprecations
- "Deprecated `X`."
- "Deprecated `X` in favor of `Y`."

## Common Verbs to Use

- Introduced
- Added
- Removed
- Deleted
- Adjusted
- Changed
- Modified
- Fixed
- Deprecated
- Improved
- Updated
- Moved
- Renamed
- Extended
- Replaced

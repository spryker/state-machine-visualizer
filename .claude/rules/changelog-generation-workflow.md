---
applyTo: '**'
description: 'Main workflow for AI to generate Spryker module changelogs and release tables'
---
# Changelog Generation Workflow

## Overview

This is the main entry point for generating changelogs and release tables for Spryker modules. Follow this workflow and reference the supporting instruction files as needed.

## Complete Workflow

### Step 1: Analyze Changes
1. **Identify changed modules**
    - Look for changes in `src/Spryker/`, `src/SprykerShop/`, `src/SprykerFeature/`
    - Include organization name (SprykerShop, SprykerFeature) in the module names in case SprykerShop or SprykerFeature org, e.g. `Product`, `SprykerShop.CategoryPage`
    - **IGNORE all `src/Pyz/` changes** - no changelogs needed for project code
    - Exclude test files, documentation, code style changes

2. **Analyze each module's changes**
    - Check file paths to determine layer (Facade, Client, Business, etc.)
    - Identify type of change (API, database, transfer, frontend, etc.)
    - Determine impact (breaking, new feature, bug fix)

   **Reference:** `spryker-architecture-reference.md` for module structure

### Step 2: Generate Release Table
1. **Determine release type** for each module (major/minor/patch)
2. **Identify constraint updates** (dependencies)
3. **Create release table** in markdown format

**Follow:** `release-table-generation.instructions.md`

### Step 3: Write Changelogs
For each module in the release table:

1. **Categorize changes** into sections:
    - Breaking Changes (major only)
    - Improvements (new features)
    - Fixes (bug fixes)
    - Deprecations
    - Adjustments

2. **Write changelog entries** following style guide
    - Use templates for common change types
    - Follow language and formatting rules
    - Include proper code references
    - **CRITICAL: Verify all class/method/field names come from actual changed files in THIS module**

**Follow:**
- `changelog-structure-templates.instructions.md` for structure and templates
- `changelog-writing-style.instructions.md` for writing style

### Step 4: Quality Assurance
Review the complete output:
- [ ] All changed modules included (except `src/Pyz/`)
- [ ] Release types match change severity
- [ ] Constraint updates are accurate
- [ ] Changelog sections in correct order
- [ ] All code references properly formatted
- [ ] American English, past tense, no pronouns
- [ ] Business value is clear
- [ ] Each entry ≤ 2 lines

## Output Format

```markdown
#### Release Table

   Module                | Release Type         | Constraint Updates         |
   :--------------------- | :------------------- | :------------------------- |
   SprykerFeature.SelfServicePortal               | minor                |  Category           |
   Category              | patch                |                            |

-----------------------------------------

#### Module Product

##### Change log

Improvements

- Added automated validation checks to help identify what needs to be fixed before products can be published.

-----------------------------------------

#### Module SprykerShop.Category

##### Change log

Fixes

- Fixed category lookup to prevent errors when accessing missing categories, improving storefront stability and customer experience.

-----------------------------------------
```

## Supporting Files Reference

| File | Purpose | When to Use |
|------|---------|-------------|
| `spryker-architecture-reference.md` | Module structure, layers, file paths | When analyzing file paths and determining API types |
| `release-table-generation.instructions.md` | Release type determination, constraint updates | When creating the release table |
| `changelog-structure-templates.instructions.md` | Changelog sections, templates, examples | When structuring changelog content |
| `changelog-writing-style.instructions.md` | Language, grammar, code references | When writing changelog entries |

## Common Scenarios

### Scenario 1: Simple Bug Fix
- **Release type:** patch
- **Sections:** Fixes only
- **No constraint updates**

### Scenario 2: New Feature
- **Release type:** minor
- **Sections:** Improvements (maybe Fixes)
- **Constraint updates:** If new dependencies added

### Scenario 3: Breaking Change
- **Release type:** major
- **Sections:** Breaking Changes first, then others
- **Constraint updates:** If dependency version increased

### Scenario 4: Multiple Modules
- **Release table:** List all modules
- **Changelogs:** One per module
- **Constraint updates:** Internal dependencies (no version) vs external (with version)

## Critical Rules

1. **ALWAYS ignore `src/Pyz/` changes** - no changelogs for project code
2. **Release table comes first** - before individual changelogs
3. **Breaking Changes section first** - in major releases only
4. **Internal dependencies** - no version number in constraint updates
5. **External dependencies** - specific version in constraint updates
6. **Code references** - always in backticks with proper syntax
7. **American English** - behavior, color, analyze, license, gray
8. **Past tense** - "Added", "Removed", "Fixed" (not "Add", "Remove", "Fix")

## Error Prevention

### Common Mistakes to Avoid
- Including `src/Pyz/` changes
- Wrong release type (major vs minor vs patch)
- Missing constraint updates for new dependencies
- Version numbers for internal dependencies in release table
- Code references without backticks
- Methods without `()` suffix
- Personal pronouns (we, you, I)
- Present tense or future tense
- British English spelling
- Entries longer than 2 lines

### Validation Checklist
Before submitting output:
1. No `src/Pyz/` changes included
2. Release table format is correct
3. All modules have changelogs
4. Sections in correct order
5. All code in backticks
6. American English, past tense
7. Business value is clear
8. Constraint updates match composer changes

## Questions to Ask Yourself

Before finalizing:
1. Would this change break existing customer implementations? → MAJOR
2. Does this add new functionality customers can use or fix issues? → MINOR
3. Is this just a small bug fix without significant code changes like new methods/variables introduction/removing? → PATCH
4. Are there new dependencies that need constraints? → Check composer.json
5. Is the business value clear from the description? → Rewrite if not
6. Are all code references properly formatted? → Check backticks, `()`, `$`

## Need Help?

- **Module structure unclear?** → Check `spryker-architecture-reference.md`
- **Unsure about release type?** → Check `release-table-generation.instructions.md`
- **Don't know which section?** → Check `changelog-structure-templates.instructions.md`
- **Formatting questions?** → Check `changelog-writing-style.instructions.md`

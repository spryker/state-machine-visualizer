---
name: prd-to-planning
description: Use when converting PRDs to planning files for autonomous AI execution. Creates planning files with absolute paths, discovers module documentation across application layers, and prompts for missing documentation before proceeding.
---

# PRD to Planning File Converter

Convert Product Requirement Documents (PRDs) into detailed planning files for autonomous AI agent execution.

## Overview

**Core principle:** Planning files must provide absolute paths to all files, leverage existing documentation, and prompt users to create missing documentation.

This skill transforms PRDs (with user stories and acceptance criteria) into implementation plans that list every file to create or modify with absolute paths, following Spryker application layer conventions.

## When to Use

Use when you need to:
- Convert a PRD to an autonomous execution plan
- Generate file-level implementation plans from user stories

## Critical Instructions

**These are non-negotiable requirements:**

1. **Planning file MUST include Quality Gates section** - Extract and include specific commands that must pass in the planning file
2. **All paths MUST be project-relative** - Never use absolute file system paths, relative paths with ../, or class names
3. **Documentation discovery is MANDATORY** - Always search for and read module documentation before generating planning files
4. **Path validation MUST be performed** - Verify all paths before outputting the planning file

## Spryker Application Layers

Spryker modules use up to 6 application layers, each with its own directory:

| Layer | Directory | Purpose |
|-------|-----------|---------|
| **Zed** | `[Module]/Zed/` | Backend business logic, admin interface |
| **Yves** | `[Module]/Yves/` | Storefront frontend controllers, forms, themes |
| **Glue** | `[Module]/Glue/` | REST API resource controllers and processors |
| **Client** | `[Module]/Client/` | Frontend API client for session and Zed communication |
| **Shared** | `[Module]/Shared/` | Transfer definitions and constants used across layers |
| **Service** | `[Module]/Service/` | Stateless utility services used across all layers |

**Each layer can have its own documentation in `[Layer]/resources/docs/README.md`**

## MANDATORY Documentation Discovery Process

**This is NOT optional. You MUST follow this process BEFORE generating any planning file.**

```mermaid
graph TD
    start((Start planning file task))
    identify[Identify modules from PRD]
    for_each[For each module]
    search[Search module docs]
    exists{Docs exist?}
    read[Read docs]
    apply[Apply patterns]
    ask{Ask user: create docs?}
    user_yes{User says yes?}
    create[Create docs first]
    note[Note missing docs]
    generate[Generate planning file]
    done((Done))

    start --> identify
    identify --> for_each
    for_each --> search
    search --> exists
    exists -->|yes| read
    exists -->|no| ask
    read --> apply
    apply -->|next module| for_each
    apply -->|all done| generate
    ask --> user_yes
    user_yes -->|yes| create
    user_yes -->|no| note
    create --> read
    note -->|next module| for_each
    note -->|all done| generate
    generate --> done
```

### Step 1: Identify Modules from PRD

Read the PRD and identify all modules mentioned or implied:
- Explicitly named modules (Customer, Cart, Checkout, etc.)
- Implied modules from acceptance criteria (payment processing → Payment module)
- Cross-cutting modules (Mail for emails, Persistence for schema changes)
- Entities relation modules (ContentProduct, ShipmentTypeServicePoint)

### Step 2: Search for Module Documentation

For EACH module, search in TWO locations:

#### Location 1: Core modules (all organizations)
```
src/{OrganizationName}/{ModuleName}/resources/docs/README.md
```

**Examples:**
- `src/Spryker/Cart/resources/docs/README.md` (Core Spryker module)
- `src/SprykerShop/CartPage/resources/docs/README.md` (Shop module)
- `src/SprykerFeature/CartFeature/resources/docs/README.md` (Feature module)

#### Location 2: Project-level modules
```
src/Pyz/{ModuleName}/resources/docs/README.md
```

### Step 3: Search for Layer-Specific Documentation

For modules found above, check EACH application layer for documentation:

```
[module-path]/resources/docs/README.md
[module-path]/resources/docs/YVES.md
[module-path]/resources/docs/GLUE.md
[module-path]/resources/docs/CLIENT.md
[module-path]/resources/docs/SHARED.md
[module-path]/resources/docs/SERVICE.md
[module-path]/resources/docs/ZED.md
```

**Use Glob tool to search efficiently:**
```
pattern: **/[ModuleName]/resources/docs/*.md
```

### Step 4: Process Documentation Results

For each module:

**If documentation EXISTS:**
1. Read the necessary documentation files
2. Extract patterns, conventions, and examples
3. Apply these patterns in the planning file
4. Reference documentation paths in planning file header

**If documentation MISSING:**
1. **STOP** - Do NOT proceed immediately
2. **ASK USER:** "No documentation found for [ModuleName] module. Should I create documentation before generating the planning file?"
3. Wait for user response
4. If user says YES: Create documentation using appropriate documentation skills, THEN proceed
5. If user says NO: Include missing documentation warning in planning file (see template below)

**Warning Template (when user skips documentation creation):**
```markdown
⚠️ **Missing Documentation Warning**

The following modules lack documentation:
- [ModuleName]: No architectural patterns documented

**Implications:**
- Implementation may not follow established conventions
- Code review may identify pattern inconsistencies
- Future maintenance may be more difficult

**Recommendation:** Create documentation before implementation or schedule for creation after MVP.
```

### Step 5: Verify Module Locations

Before generating paths, verify modules exist:

**Check all organization locations:**
```bash
# Core modules (check all organizations)
ls src/{OrganizationName}/{ModuleName}/
# Examples: src/Spryker/Cart/, src/SprykerShop/CartPage/, src/SprykerFeature/CartFeature/

# Project layer
ls src/Pyz/{ModuleName}/
```

**Module Verification Failure Handling:**

If module doesn't exist at expected location:
1. **STOP** - Do not proceed with planning file generation
2. **ASK USER:** "Module [ModuleName] not found at expected location. Should I:
   - Create the module structure first?
   - Use a different module location?
   - Skip this module (if optional)?"
3. Wait for user decision
4. Based on user response:
   - **Create module:** Set up module structure using Spryker conventions, THEN proceed
   - **Different location:** Ask for correct path and verify it exists
   - **Skip module:** Note in planning file that module must be created before implementation

## Planning File Structure

```markdown
# Implementation Plan: [Feature Name]

## Documentation Used
- [ModuleName] (Zed layer): [relative path to docs]
- [ModuleName] (Glue layer): [relative path to docs]

## Documentation Missing
- [ModuleName]: No documentation found (should be created)

## Quality Gates
[Need to be gathered]

---

## [US-001]: [User Story Title]

### Acceptance Criteria
[Copy from PRD]

### Files to Create

**File:** [relative path]
**Purpose:** [What this file does]
**Requirements:**
- [Specific implementation details]
- [Follow patterns from documentation]
- [Dependencies/imports needed]

### Files to Modify

**File:** [relative path]
**Changes needed:**
- [Specific modifications]
- [Why this change is needed]

### Testing

**Test File:** [relative path to test]
**Test Methods:**
- testGiven[Context]When[Action]Then[ExpectedResult]()

### Commands to Run
```bash
[Commands needed after implementing this story]
```

---

[Repeat for each user story]
```

## Path Requirements

**ALL file paths in planning files MUST be project-relative paths.**

Project-relative paths start from the project root (where composer.json lives) and use forward slashes.

### ✅ CORRECT - Project-relative paths:
```
src/Spryker/Customer/src/Spryker/Zed/Customer/Business/CustomerFacade.php
src/Spryker/Shared/Customer/Transfer/customer.transfer.xml
tests/SprykerTest/Zed/Customer/Business/CustomerFacadeTest.php
resources/plan/PRD/Features/EmailVerification/email-verification.prd.md
```

### ❌ WRONG - Absolute file system paths:
```
/Users/username/projects/suite-2/src/Spryker/Customer/Business/CustomerFacade.php
/path/to/project/src/Spryker/Customer/Business/CustomerFacade.php
C:\Users\project\src\Spryker\Customer\Business\CustomerFacade.php
```

### ❌ WRONG - Relative paths with ../ or ./:
```
../Customer/Business/CustomerFacade.php
./src/Customer/Business/CustomerFacade.php
```

### ❌ WRONG - Class names only:
```
CustomerFacade
Spryker\Zed\Customer\Business\CustomerFacade
```

### ❌ WRONG - Abbreviated paths:
```
Customer/Business/Facade.php
```

**Why project-relative:** AI agents executing the plan need exact paths from project root.
- Absolute paths (`/Users/...`) break on different machines
- Relative paths (`../`) require context and can fail
- Class names require resolution
- Project-relative paths work universally from project root

## Path Validation Before Output

**Before writing the planning file, validate EVERY path using this checklist:**

- [ ] All file paths start from project root (no leading `/` or drive letter)
- [ ] No relative path segments (`../`, `./`)
- [ ] No absolute file system paths (`/Users/...`, `/path/to/...`, `C:\...`)
- [ ] No class names only (must be full file paths)
- [ ] No abbreviated paths (use complete directory structure)
- [ ] All paths use forward slashes `/` (even on Windows)
- [ ] Paths follow Spryker directory conventions (`src/{Org}/{Module}/...`)

**If ANY path fails validation:**
1. **STOP** - Do not output the planning file
2. Fix the path to be project-relative
3. Re-validate all paths
4. Only then output the planning file

## Quality Gate Gethering

PRDs do NOT include a "Quality Gates" section. This MUST be gathered and included in planning file.
```

**Include in planning file:**
```markdown
## Quality Gates (Run After Each User Story)
```bash
docker/sdk testing codecept run -c path/to/{ModuleName}
docker/sdk cli vendor/bin/spryker-ci spryker-ci --latest
```
```

## Mapping Acceptance Criteria to Files

For each acceptance criterion in a user story, identify:
1. **Which files** need to be created or modified
2. **What changes** are needed in each file
3. **Test files** to verify the criterion
4. **Commands** to run after changes

**Example:**

**Acceptance Criterion:** "Add `email_verified` boolean column to customer table"

**Maps to:**
- **Modify:** `src/Spryker/Customer/Persistence/Propel/Schema/spy_customer.schema.xml` - Add column definition
- **Modify:** `src/Spryker/Shared/Customer/Transfer/customer.transfer.xml` - Add transfer property
- **Command:** `docker/sdk cli console propel:install`
- **Command:** `docker/sdk cli console transfer:generate`
- **Test:** `tests/SprykerTest/Zed/Customer/Persistence/CustomerPersistenceTest.php` - Verify column exists

## Common Mistakes

| Mistake | Why It's Wrong | Fix |
|---------|----------------|-----|
| "Inferred from codebase" without docs | Misses established patterns | Always search for docs first |
| Skip doc check under time pressure | Leads to inconsistent implementation | Doc discovery is MANDATORY |
| Only check module-level docs | Misses layer-specific conventions | Check all 6 layer doc locations |
| Assume module locations | Module might not exist or be in Pyz/ | Verify module exists before generating paths |
| Use class names instead of paths | AI can't find files | Always use absolute file system paths |
| Create planning file before doc check | Wrong patterns applied | Doc discovery FIRST, planning SECOND |

## Red Flags - STOP and Reconsider

If you're thinking any of these thoughts, STOP:

- "I'll just infer patterns from the codebase" → NO. Search for docs first.
- "Documentation search will take too long" → It takes 30 seconds. Do it.
- "The user is in a hurry, skip docs" → Doc discovery is MANDATORY.
- "I already know Spryker patterns" → Modules evolve. Check current docs.
- "No docs exist, so I'll improvise" → ASK USER if docs should be created.
- "I'll use relative paths, AI can figure it out" → NO. Use absolute paths only.

## PRD Locations

PRDs can be in two locations:

### Location 1: Global features
```
[project-root]/resources/plan/PRD/Features/[Feature]/[name].prd.md
```

### Location 2: Module-specific
```
src/{OrganizationName}/{Module}/resources/plan/PRD/[name].prd.md
```

**Examples:**
- `src/Spryker/Cart/resources/plan/PRD/cart-vouchers.prd.md`
- `src/SprykerShop/CartPage/resources/plan/PRD/cart-ui-redesign.prd.md`

**Search both when looking for PRDs.**

## Example Workflow

**User:** "Create a planning file from this PRD: resources/plan/PRD/Features/EmailVerification/email-verification.prd.md"

**You:**

1. ✅ Read PRD, identify modules: Customer, Mail, CustomersRestApi
2. ✅ Search for Customer docs:
   - Check `src/Spryker/Customer/resources/docs/README.md` → Not found
   - Check `src/Pyz/Customer/resources/docs/README.md` → Not found
   - Check layer-specific docs: `src/Spryker/Customer/Zed/resources/docs/README.md` → FOUND!
3. ✅ Read Customer Zed documentation, extract patterns
4. ✅ Search for Mail docs: None found
5. ✅ Ask user: "No documentation found for Mail module. Should I create documentation before generating the planning file?"
6. ✅ User says "No, proceed"
7. ✅ Search for CustomersRestApi docs: None found
8. ✅ Ask user: "No documentation found for CustomersRestApi module. Should I create documentation?"
9. ✅ User says "Yes"
10. ✅ Create CustomersRestApi documentation first
11. ✅ NOW generate planning file:
    - Use absolute paths
    - Apply Customer Zed patterns from docs
    - Apply CustomersRestApi patterns from newly created docs
    - Note that Mail module lacks documentation
    - Extract quality gates from PRD
    - Map each acceptance criterion to specific files

## Rationalization Table

These are common excuses agents use to skip the MANDATORY documentation discovery process. All are wrong.

| Excuse | Reality | Response |
|--------|---------|----------|
| "I'll infer patterns from the codebase" | Misses documented conventions | NO. Search for documentation FIRST. |
| "Documentation search takes too long" | Takes 30 seconds with Glob | Doc discovery is MANDATORY, not optional. |
| "User is in a hurry, skip docs" | Time pressure doesn't override quality | STOP and ask user. They decide, not you. |
| "I already know Spryker patterns" | Modules evolve, patterns change | Check CURRENT documentation, not assumptions. |
| "No docs exist, so I'll improvise" | Creates inconsistent code | ASK USER if docs should be created first. |
| "User gave me doc path, I don't need to search" | Misses other layer-specific docs | Search ALL 6 layers, not just what user mentioned. |
| "I'll create basic plan now, add docs later" | Wrong patterns get baked in | Documentation FIRST, planning SECOND. |
| "This module is simple, doesn't need docs" | Simplicity ≠ no documentation | Follow process for ALL modules, no exceptions. |

**ALL of these mean: STOP. Follow the MANDATORY documentation discovery process.**

## Checklist Before Outputting Planning File

- [ ] Identified all modules from PRD
- [ ] Searched for module documentation (both core and Pyz locations)
- [ ] Searched for layer-specific documentation (all 6 layers)
- [ ] Read necessary documentation
- [ ] Asked user about creating missing documentation
- [ ] All file paths are relative
- [ ] No absolute paths or class names used
- [ ] Quality gates gathered
- [ ] Each acceptance criterion mapped to specific files
- [ ] Test files included for each user story
- [ ] Commands to run after each user story are listed
- [ ] Patterns from documentation applied consistently
- [ ] Planning file notes which documentation was used
- [ ] Planning file notes which documentation is missing

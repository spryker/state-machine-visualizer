---
name: module-documentation
description: Use when documenting Spryker core modules - orchestrates layer-specific documentation into split files
---

# Spryker Module Documentation Orchestrator

## Overview

Document Spryker core modules by discovering which layers exist and dispatching to layer-specific documentation skills. Creates split documentation structure with main README.md and layer-specific files.

**Core principle**: Each application layer gets its own documentation file for maintainability and focused work.

## When to Use

Use when:
- User asks to document a Spryker core module
- Creating/updating documentation in `resources/docs/` directory
- Module path matches `src/{OrganizationName}/{ModuleName}/src/Spryker/{Layer}/{ModuleName}/`

Do NOT use for:
- Project-level (Pyz) module documentation
- Feature documentation (use feature-documentation skill instead)
- Single-layer documentation updates (use layer-specific skill directly)

## Documentation Structure

### Output Files

Create these files in `src/{OrganizationName}/{ModuleName}/resources/docs/`:

```
README.md          # Main index with overview and links
ZED.md            # Zed layer documentation (if exists)
YVES.md           # Yves layer documentation (if exists)
CLIENT.md         # Client layer documentation (if exists)
GLUE.md           # Glue layer documentation (if exists)
SHARED.md         # Shared layer documentation (if exists)
SERVICE.md        # Service layer documentation (if exists)
```

## Workflow

### Step 1: Discover Layers

Check which layers exist by verifying directories:

| Layer | Path to Check |
|-------|---------------|
| Zed | `src/{OrganizationName}/{Module}/src/Spryker/Zed/{Module}/` |
| Yves | `src/{OrganizationName}/{Module}/src/Spryker/Yves/{Module}/` |
| Client | `src/{OrganizationName}/{Module}/src/Spryker/Client/{Module}/` |
| Glue | `src/{OrganizationName}/{Module}/src/Spryker/Glue/{Module}/` |
| Shared | `src/{OrganizationName}/{Module}/src/Spryker/Shared/{Module}/` |
| Service | `src/{OrganizationName}/{Module}/src/Spryker/Service/{Module}/` |

### Step 2: Create Main README.md

Write `src/{OrganizationName}/{ModuleName}/resources/docs/README.md` with:

```markdown
# {ModuleName} Module

## Overview
[Brief module description and purpose]

## Application Layers

[For each layer that exists, link to its file]
- [Zed Layer](./ZED.md) - Backend business logic and administration
- [Yves Layer](./YVES.md) - Storefront frontend
- [Client Layer](./CLIENT.md) - Frontend API client
- [Glue Layer](./GLUE.md) - REST API
- [Shared Layer](./SHARED.md) - Shared code and transfers
- [Service Layer](./SERVICE.md) - Utility services

[For layers that don't exist, note: "Not present in this module"]

## Architecture Summary
[key features, extension points]
```

### Step 3: Document Each Layer

For EACH layer that exists, use the corresponding skill:

| Layer Exists | Skill to Use | Output File |
|--------------|--------------|-------------|
| Zed | **REQUIRED**: Use `module-documentation-zed` | `ZED.md` |
| Yves | **REQUIRED**: Use `module-documentation-yves` | `YVES.md` |
| Client | **REQUIRED**: Use `module-documentation-client` | `CLIENT.md` |
| Glue | **REQUIRED**: Use `module-documentation-glue` | `GLUE.md` |
| Shared | **REQUIRED**: Use `module-documentation-shared` | `SHARED.md` |
| Service | **REQUIRED**: Use `module-documentation-service` | `SERVICE.md` |

**CRITICAL**: You MUST invoke the layer-specific skill for each layer. Do not skip this step.

## Main README.md Template

```markdown
# {ModuleName} Module

## Overview

[1-2 paragraph description of module purpose and capabilities]

## Application Layers

- [Zed Layer](./ZED.md) - Backend business logic and administration
- [Yves Layer](./YVES.md) - Storefront frontend
- [Client Layer](./CLIENT.md) - Frontend API client
- [Glue Layer](./GLUE.md) - REST API
- [Shared Layer](./SHARED.md) - Shared code and transfers
- [Service Layer](./SERVICE.md) - Utility services

## Architecture Summary

### Design Patterns Used
[List patterns: Facade, Repository, Factory, Plugin, etc.]

### Extension Points
[List plugin interfaces this module provides]

### Key Features
[Bullet list of major capabilities]

## Dependencies

### Required Modules
[From composer.json require section]

### Optional Integrations
[From composer.json suggest section]
```

## Red Flags - You're Taking Shortcuts

- "I'll just update README.md" - NO, create split structure
- "Zed.md is enough" - Document ALL existing layers
- "I'll skip the orchestrator" - Main README.md is required
- "Layer doesn't exist so I'll skip the file" - Correct, only create files for existing layers
- "I'll combine layers in one file" - Each layer gets its own file

## Verification Before Completion

- [ ] Main README.md exists with overview and links
- [ ] For each existing layer: layer-specific .md file created
- [ ] For each layer file: Used the corresponding layer-specific skill
- [ ] Main README links to all layer files
- [ ] No layer documentation in main README (only in layer files)

## Common Rationalizations - STOP THESE

| Excuse | Reality |
|--------|---------|
| "One file is simpler" | Split files enable focused work and parallel documentation |
| "Main README should have everything" | Main README is an index, layer files have details |
| "I documented Zed, that's enough" | ALL existing layers must be documented |
| "I'll create the structure later" | Create the split structure from the start |

## The Bottom Line

**Main README = index and overview. Layer files = detailed documentation.**

Always create the split structure. Always use layer-specific skills. No shortcuts.

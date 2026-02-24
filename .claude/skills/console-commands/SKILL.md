---
name: console-commands
description: Use when running Spryker cache clearing, test building, or test execution commands in docker/sdk environment
---

# Spryker Console Commands

## Overview

Spryker requires specific docker/sdk command patterns for cache management and testing. Using incorrect commands leads to cache not clearing or tests not running.

## When to Use

Use this skill when you need to:
- Clear Glue API cache after class changes or constructor modifications
- Build test classes for a module
- Run tests for a specific module
- Run tests filtered by group annotation

## Command Reference

### Cache Clearing

| Purpose | Command |
|---------|---------|
| Clear Glue Backend API cache | `docker/sdk cli GLUE_APPLICATION=GLUE_BACKEND glue cache:clear` |
| Clear Glue Storefront API cache | `docker/sdk cli GLUE_APPLICATION=GLUE_STOREFRONT glue cache:clear` |
| Clear generic Glue cache | `docker/sdk cli glue cache:clear` |

**When to clear cache:**
- After adding new classes
- After changing class constructor arguments
- After modifying dependency injection

### Testing Commands

| Purpose | Command Pattern |
|---------|-----------------|
| Build test classes for module | `docker/sdk testing codecept build -c src/Spryker/{ModuleName}` |
| Run all tests for module | `docker/sdk testing codecept run -c src/Spryker/{ModuleName}` |
| Run tests by group | `docker/sdk testing codecept run -c src/Spryker/{ModuleName} -g {GroupName}` |

**Important:**
- Use `-c src/Spryker/{ModuleName}` flag, NOT test directory paths
- `{ModuleName}` is the actual module name (e.g., `ProductCategory`, `Cart`)
- `{GroupName}` comes from `@group` annotations in test classes ONLY
- Do NOT add extra filter flags or patterns

## Examples

**Clear cache after adding new route processor:**
```bash
docker/sdk cli GLUE_APPLICATION=GLUE_BACKEND glue cache:clear
```

**Build and run tests for Customer module:**
```bash
# Build first
docker/sdk testing codecept build -c src/Spryker/Customer

# Then run
docker/sdk testing codecept run -c src/Spryker/Customer
```

**Run only integration tests for Payment module:**
```bash
docker/sdk testing codecept run -c src/Spryker/Payment -g integration
```

## Common Mistakes

| ❌ Wrong | ✅ Correct | Why |
|----------|-----------|-----|
| `console cache:empty` | `GLUE_APPLICATION=GLUE_BACKEND glue cache:clear` | Different cache systems |
| `codecept run tests/Spryker/...` | `codecept run -c src/Spryker/Module` | Wrong path pattern |
| `vendor/bin/codecept build` | `docker/sdk testing codecept build` | Must use docker/sdk wrapper |
| `-g integration --filter "*Module*"` | `-g integration` | Don't add unnecessary filters |

## Red Flags

These patterns indicate you're using wrong commands:
- Using `console cache:` prefix for Glue cache
- Using `tests/` paths instead of `-c src/Spryker/`
- Calling `vendor/bin/codecept` directly
- Adding `--filter` when using `-g`
- Making up commands not listed above

**If you catch yourself doing any of these: STOP and use the exact commands from this reference.**

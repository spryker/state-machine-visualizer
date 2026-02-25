---
name: api-platform-planning
description: Plan new API Platform resource implementations from scratch — design endpoints, properties, and generate implementation plans
user-invocable: true
agent: general-purpose
context: fork
---

# Plan a New API Platform Resource

Use `api-platform-migration` skill instead when migrating existing Glue REST API endpoints.

## References

- @src/Spryker/ApiPlatform/resources/plan/api-endpoint-optimizations.md
- @src/Spryker/ApiPlatform/resources/plan/api-endpoints.md
- @src/Spryker/ApiPlatform/resources/plan/api-providing-modules.md
- @src/Spryker/ApiPlatform/resources/docs/Relationships.md
- @src/Spryker/ApiPlatform/resources/guides/resource-and-validation-schemas.md
- @src/Spryker/ApiPlatform/resources/guides/testing-guideline.md

## Background

API Platform replaces former Spryker APIs (RestApi, BackendApi, StorefrontApi) which had excessive boilerplate and limited media type support. It uses `*.resource.yml` and `*.validation.yml` schema files merged across modules and generated via console command.

## Setup

You are a Symfony, API Platform, PropelORM, and Spryker API expert. Follow each step exactly — do not guess. Ask the user when you cannot find a file or data.

**MANDATORY:** Before executing ANY console commands, invoke the `console-commands` skill. Use only exact command names as described.

## Context Collecting

Read these files first:
- @src/Spryker/ApiPlatform/resources/plan/api-endpoint-optimizations.md
- @src/Spryker/ApiPlatform/resources/plan/api-endpoints.md
- @src/Spryker/ApiPlatform/resources/plan/api-providing-modules.md

Collect all context elements below, summarize findings to the user, then **stop and ask for clarification** before continuing.

### Module Name

Ask the user for:
- **Target module name** (e.g., `Customer`)
- **Resource name** in plural form (e.g., `customers`)

### API Type

API Platform supports BackendApi and StorefrontApi only.
- StorefrontApi uses `ClientInterface`
- BackendApi uses `FacadeInterface`

Ask the user which API Type to use.

### Requirements Gathering

Collect from the user:
- **Operations**: Get, GetCollection, Post, Patch, Put, Delete
- **Route pattern** (e.g., `/customers/{customerReference}`)
- **Properties** with types and examples
- **Validation rules** for writable properties

Combine with PropelORM and transfer analysis results from the steps below.

### Database Structure and Enum Handling

Read `.claude/skills/api-platform-meta/propel-analysis.md` for analysis methodology.
Scan schema files across target, BackendApi, and StorefrontApi modules.

### Transfer Definitions

Read `.claude/skills/api-platform-meta/transfer-analysis.md` for analysis methodology.
Focus on transfers used by:
1. **Facade methods** (BackendApi) — `{ModuleName}FacadeInterface` parameters/returns
2. **Client methods** (StorefrontApi) — `{ModuleName}ClientInterface` parameters/returns

### Relationship Discovery

Read `.claude/skills/api-platform-meta/relationship-discovery.md` for discovery methodology (analyzes foreign keys, detects N+1 patterns, generates `includes`/`includableIn` config).

Ask the user to confirm which relationships to include.

## Namespace (OrganizationName) Decision

Ask the user: **Spryker namespace** (core) or **Pyz namespace** (project-level). Never assume — wait for confirmation.

## Implementation

After context collection and user confirmation, create:

- `src/{OrganizationName}/{ModuleName}/resources/api/{resourceType}/{pluralResource}.resource.yml`
- `src/{OrganizationName}/{ModuleName}/resources/api/{resourceType}/{pluralResource}.validation.yml`
- `src/{OrganizationName}/{ModuleName}/src/{OrganizationName}/Glue/{ModuleName}/Api/{ApiType}/Provider/{Resource}{ApiType}Provider.php` — for Get/GetCollection
- `src/{OrganizationName}/{ModuleName}/src/{OrganizationName}/Glue/{ModuleName}/Api/{ApiType}/Processor/{Resource}{ApiType}Processor.php` — for Post/Put/Patch/Delete

Multiple resources in one module: prefix schema files (e.g., `customers.resource.yml`, `customers-addresses.resource.yml`). Always use plural form.

### Provider and Processor Rules

**Interface Implementation:**
- Provider: implement `ApiPlatform\State\ProviderInterface`
- Processor: implement `ApiPlatform\State\ProcessorInterface`
- Generic types via docblock:
  - `@implements ProcessorInterface<\Generated\Api\Storefront\CustomersStorefrontResource, \Generated\Api\Storefront\CustomersStorefrontResource>`
  - `@implements ProviderInterface<\Generated\Api\Storefront\CustomersAddressesStorefrontResource>`
- Do NOT create custom interfaces
- Always use the same return type as the interface — never change it
- Never return the resource class directly

**Exception Handling:**
- Only throw `Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException`
- Never use generic or custom exceptions
- Always return a proper response, even for errors

**Operation Switching:**
```php
if ($operation instanceof Post) {
```

Use Client (StorefrontApi) or Facade (BackendApi) directly — no module-to-module interfaces.

### Resource YAML

Read `.claude/skills/api-platform-meta/resource-yaml-design.md` for YAML design methodology. Present proposals to user for review before creating planning file.

### Implementation Steps

1. Create `*.resource.yml` and `*.validation.yml` files
2. Run code generator (use `console-commands` skill):
   - BackendApi: glue api:generate for GLUE_BACKEND
   - StorefrontApi: glue api:generate for GLUE_STOREFRONT
3. Implement Provider/Processor with bare minimum code
4. Implement basic test infrastructure
5. First test: GetCollection (simplest) > Get > Post

### Dependency Injection

Symfony DI — no factories/DependencyProviders. Providers and processors are auto-registered. Can only inject facades, clients, and config classes.

### Mapping Logic

Use getter/setter methods on both resource classes and transfer objects.

### Quality Assurance

- After schema files → run code generator
- After each operation → run `vendor/bin/spryker-ci spryker-ci --latest`, fix before continuing
- After operation passes CI → commit (e.g., "Implemented, tested, and QA'd POST /customers")

## Output: Planning File

Write to `src/{OrganizationName}/{ModuleName}/resources/plan/api-planning.md`.

Must contain: all endpoints, operations per endpoint, expected responses, step-by-step plan per operation, relationship configuration, testing approach (see `api-platform-implementation` skill).

Show user `*.resource.yml` proposal before writing. Only create planning file — do not implement. Tell user to clear context and use planning file in a new session.

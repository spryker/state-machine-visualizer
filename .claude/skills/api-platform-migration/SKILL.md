---
name: api-platform-migration
description: Migrate existing Glue REST API endpoints to the API Platform — analyzes existing implementations, discovers relationships, and generates migration plans
user-invocable: true
agent: general-purpose
context: fork
---

# Migrate a Glue REST API Endpoint to API Platform

## Background

Former Spryker APIs (RestApi, BackendApi, StorefrontApi) are being replaced by API Platform due to excessive boilerplate, single media type limitation, and poor documentation. API Platform uses `*.resource.yml` and `*.validation.yml` schema files merged across modules and generated via console command.

Existing Glue implementations are partially wrong — watch for: database IDs exposed instead of unique identifiers (customerReference, sku), missing validations/descriptions/examples, and business logic misplaced in API layer modules.

## References

- @src/Spryker/ApiPlatform/resources/plan/api-endpoint-optimizations.md
- @src/Spryker/ApiPlatform/resources/plan/api-endpoints.md
- @src/Spryker/ApiPlatform/resources/plan/api-providing-modules.md
- @src/Spryker/ApiPlatform/resources/docs/Relationships.md
- @src/Spryker/ApiPlatform/resources/guides/resource-and-validation-schemas.md
- @src/Spryker/ApiPlatform/resources/guides/testing-guideline.md

## Setup

You are a Symfony, API Platform, PropelORM, and Spryker API expert. Follow each step exactly — do not guess. Ask the user when you cannot find a file or data.

**MANDATORY:** Before executing ANY console commands, invoke the `console-commands` skill. Use only exact command names as described.

## Context Collecting

Read these files first:
- @src/Spryker/ApiPlatform/resources/plan/api-endpoint-optimizations.md
- @src/Spryker/ApiPlatform/resources/plan/api-endpoints.md
- @src/Spryker/ApiPlatform/resources/plan/api-providing-modules.md

Collect all context elements below, summarize findings to the user, then **stop and ask for clarification** before continuing.

### Module Names

- **Target module**: where new code goes (e.g., `Customer`)
- **Source modules**: existing implementation — naming patterns:
  - `{PluralForm}RestApi` (e.g., `CustomersRestApi`)
  - `{PluralForm}BackendApi` (e.g., `CustomersBackendApi`)
  - `{PluralForm}StorefrontApi` (e.g., `CustomersStorefrontApi`)
- Check existence via `src/{OrganizationName}/{ModuleName}`

### API Types

API Platform supports BackendApi and StorefrontApi only.
- `ClientInterface` usage → StorefrontApi
- `FacadeInterface` usage → BackendApi
- Ask the user if type cannot be detected.

### Existing Endpoint Definition

Check *RestApi, *BackendApi, *StorefrontApi modules:
- Controller directory: `@Glue` annotations for endpoint details
- Plugin directory: routing information

Code examples:
- @src/Spryker/AgentAuthRestApi/src/Spryker/Glue/AgentAuthRestApi/Controller/AgentAccessTokensResourceController.php
- @src/Spryker/AgentAuthRestApi/src/Spryker/Glue/AgentAuthRestApi/Plugin/GlueApplication/AgentAccessTokensResourceRoutePlugin.php

Specification files (only scan when `api-endpoints.md` lacks information):
- @src/Generated/Glue/Specification/spryker_rest_api.schema.yml
- @src/Generated/GlueBackend/Specification/spryker_backend_api.schema.yml
- @src/Generated/GlueStorefront/Specification/spryker_storefront_api.schema.yml

### Validation Schema

Check for: `src/{OrganizationName}/{PluralForm}RestApi/src/{OrganizationName}/Glue/{PluralForm}RestApi/Validation/{ResourceName}.validation.yaml`

Uses Symfony/Spryker constraints — include in new `*.validation.yml`. Only add validation schema if there are actual rules to apply.

### Database Structure and Enum Handling

Read `.claude/skills/api-platform-meta/propel-analysis.md` for analysis methodology.
Scan schema files across target, RestApi, BackendApi, and StorefrontApi modules.

### Transfer Definitions

Read `.claude/skills/api-platform-meta/transfer-analysis.md` for analysis methodology.
Focus on transfers used by:
1. **Facade methods** (BackendApi) — `{ModuleName}FacadeInterface` parameters/returns
2. **Client methods** (StorefrontApi) — `{ModuleName}ClientInterface` parameters/returns
3. **Existing REST API** — `@Glue` annotation `responseAttributesClassName`

**Prefer Facade/Client transfers over REST API-specific transfers** (`Rest*Attributes` were often unnecessary wrappers).

### Injected Dependencies

Read project DependencyProvider of source modules. List plugins used for the API. Plugins validating data can make properties required beyond database schema.

Validation schema for plugin-provided validation MUST be added to the module where the plugin was found.

### Wrong Implementation

Source modules may contain logic belonging in the target module. To discover:
- Scan `src/{OrganizationName}/{ModuleName}Extension` for plugin interfaces
- Use LSP to find implementations
- List implementing classes in the migration plan with migration paths

### Relationship Discovery

Read `.claude/skills/api-platform-meta/relationship-discovery.md` for discovery methodology (analyzes foreign keys, old Glue plugins, detects N+1 patterns, generates `includes`/`includableIn` config).

Ask the user to confirm which relationships to include.

## Deprecating Modules

Mark source modules as abandoned in `composer.json`:
```json
{
  "abandoned": "spryker/[target-module-name]"
}
```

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

## Output Files

All files go to `src/{OrganizationName}/{ModuleName}/resources/plan/`:

### `api-planning.md`
Must contain: all endpoints, operations per endpoint, expected responses, step-by-step plan per operation, relationship configuration, testing approach (see `api-platform-implementation` skill).

Show user `*.resource.yml` proposal before writing. Only create planning files — do not implement. Tell user to clear context and use planning file in a new session.

### `api-refactoring-planning.md`
All wrong implementation findings and migration paths.

### `api-migration.md`
Project migration guide: endpoint naming changes, plugins to move/add/remove.

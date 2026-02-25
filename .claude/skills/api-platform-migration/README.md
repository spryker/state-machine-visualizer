# API Platform Migration Skill

AI-powered tool for migrating existing Glue REST API, BackendApi, and StorefrontApi endpoints to API Platform in Spryker.

## Purpose

Migrate existing Glue endpoints to API Platform — analyzes existing implementations, audits for wrong patterns, discovers relationships, and generates comprehensive migration plans.

## When to Use

- An existing Glue REST API endpoint needs to be moved to API Platform
- An existing BackendApi or StorefrontApi endpoint needs to be moved to API Platform
- You want a structured migration plan before touching any code

## What It Does

- Analyzes existing controllers, plugins, and specifications
- Discovers relationships from old Glue plugins and PropelORM schemas
- Audits existing code for wrong implementations (database IDs in API, missing validations, misplaced logic)
- Generates resource and validation YAML proposals
- Creates planning, refactoring, and migration documents

## Output

Files generated in `src/{OrganizationName}/{ModuleName}/resources/plan/`:

| File | Purpose |
|------|---------|
| `api-planning.md` | Complete implementation plan with step-by-step checklist |
| `api-refactoring-planning.md` | Wrong implementation migration plan |
| `api-migration.md` | Project migration guide for endpoint consumers |

## Quick Start

```bash
/api-platform-migration
```

The AI will guide you through:
1. **Module Selection** — Identify source and target modules
2. **Context Collection** — Analyze endpoints, validations, database schemas, transfers
3. **Wrong Implementation Audit** — Flag misplaced logic and bad patterns
4. **Relationship Discovery** — Find and configure relationships
5. **YAML Review** — Review and approve resource configurations
6. **Plan Generation** — Create implementation, refactoring, and migration plans

## Migration Context

### Why Migrate?

The old Glue REST API has issues:
- Too many classes required for routing and data handling (Plugins, Controllers, etc.)
- Limited to one media type (JSON:API)
- Requires console command execution for updating the specification
- Not well documented

API Platform solves all of these by using YAML-driven resource definitions that generate everything needed.

### What Gets Audited

The skill checks existing implementations for common problems:
- Using database IDs instead of unique identifiers (customerReference, sku)
- Missing validations for resource properties
- Missing descriptions and examples for SwaggerUI documentation
- Logic living in API layer modules that belongs in the target module

## Workflow

```mermaid
graph TD
    A[Run /api-platform-migration] --> B[Identify Source & Target Modules]
    B --> C[Analyze Existing Endpoints]
    C --> D[Audit Wrong Implementations]
    D --> E[Analyze Database & Transfers]
    E --> F[User Review: Context Data]
    F --> G[Discover Relationships]
    G --> H[User Review: Relationships]
    H --> I[Generate YAML Proposals]
    I --> J[User Review: YAML]
    J --> K[Generate Planning Files]
    K --> L[New Session]
    L --> M[Run /api-platform-implementation]
```

## Supporting Skills

These skills are invoked automatically during migration:

| Skill | Purpose |
|-------|---------|
| `propel-analysis` | Analyze database schemas for entity structure, enums, foreign keys |
| `transfer-analysis` | Analyze transfer definitions for DTO property mapping |
| `api-relationship-discovery` | Discover and configure resource relationships |
| `api-resource-yaml-design` | Design resource and validation YAML files |

## Best Practices

### Before Starting
1. **Know the source module** — Have the module name ready (e.g., `CustomersRestApi`)
2. **Check for existing plans** — Look in `src/Spryker/{ModuleName}/resources/plan/`
3. **Start with one endpoint** — Migrate one simple module first before tackling complex ones

### During Migration Planning
1. **Review context carefully** — Approve each phase before continuing
2. **Pay attention to the audit** — Wrong implementations need refactoring before migration
3. **Confirm relationships** — Verify discovered relationships make sense
4. **Check YAML proposals** — Ensure property types and examples are correct

### After Planning
1. **Clear context** — Start a new session for implementation
2. **Use `/api-platform-implementation`** — Execute the generated plan
3. **Follow TDD** — Let tests guide the implementation
4. **Commit per operation** — After each operation is working and CI is green

### Common Pitfalls
- Carrying over database IDs from old endpoints instead of using unique identifiers
- Skipping the wrong implementation audit
- Not validating enum values from PropelORM schemas
- Forgetting to mark source modules as abandoned in `composer.json`
- Using TransactionHelper instead of ConnectionHelper in tests

## Troubleshooting

### "Cannot find source module"
- Check naming patterns: `{ResourceNamePluralForm}RestApi`, `{ResourceNamePluralForm}BackendApi`, `{ResourceNamePluralForm}StorefrontApi`
- Verify module exists: `ls src/Spryker/{ModuleName}`
- Module names are case-sensitive

### "Cannot determine API type"
- Code using a `ClientInterface` is StorefrontApi
- Code using a `FacadeInterface` is BackendApi
- If unclear, the skill will ask you

### "Relationship not loading"
- Clear Glue cache: `docker/sdk cli GLUE_APPLICATION=GLUE_STOREFRONT glue cache:clear`
- Verify bi-directional config: Check both `includes` and `includableIn`
- Check resource names match exactly

### "Tests failing"
- Review validation rules in YAML
- Check provider/processor implementation
- Verify test data meets requirements
- Use ConnectionHelper (not TransactionHelper)

## References

### Documentation
- `src/Spryker/ApiPlatform/resources/docs/Relationships.md`
- `src/Spryker/ApiPlatform/resources/guides/resource-and-validation-schemas.md`
- `src/Spryker/ApiPlatform/resources/guides/testing-guideline.md`

### Related Skills
- Planning (new APIs): `.claude/skills/api-platform-planning/SKILL.md`
- Implementation: `.claude/skills/api-platform-implementation/SKILL.md`

### Project Guidelines
- Coding Standards: `CLAUDE.md`

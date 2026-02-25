# API Platform Skills

AI-powered tools for building and migrating API Platform endpoints in Spryker.

## Skills Overview

### `api-platform-planning` — New API Endpoints
**Purpose:** Plan new API Platform resources from scratch when no existing Glue endpoint exists.

**What it does:**
- Collects requirements from the user (operations, routes, properties)
- Analyzes database schemas and transfer definitions
- Discovers relationships from PropelORM foreign keys
- Generates resource and validation YAML proposals
- Creates a comprehensive planning document

**Output:**
- `src/{OrganizationName}/{Module}/resources/plan/api-planning.md` — Implementation plan

### `api-platform-migration` — Migrate Existing Endpoints
**Purpose:** Migrate existing Glue REST API, BackendApi, or StorefrontApi endpoints to API Platform.

**What it does:**
- Analyzes existing controllers, plugins, and specifications
- Discovers relationships from old Glue plugins and PropelORM schemas
- Audits existing code for wrong implementations
- Generates resource and validation YAML proposals
- Creates planning, refactoring, and migration documents

**Output:**
- `src/{OrganizationName}/{Module}/resources/plan/api-planning.md` — Implementation plan
- `src/{OrganizationName}/{Module}/resources/plan/api-refactoring-planning.md` — Refactoring needs
- `src/{OrganizationName}/{Module}/resources/plan/api-migration.md` — Project migration guide

### `api-platform-implementation` — Execute Plans
**Purpose:** Implements the plan created by either the planning or migration skill.

**What it does:**
- Reads and executes the planning file step-by-step
- Generates resource classes using API Platform
- Implements Provider and Processor classes
- Creates test infrastructure
- Runs tests using TDD approach
- Validates with Spryker CI

## Quick Start

### Planning a New API Endpoint

```bash
/api-platform-planning
```

The AI will guide you through:
1. **Module & Resource** — Identify target module and resource name
2. **Requirements** — Define operations, routes, properties
3. **Context Collection** — Analyze database schemas, transfers
4. **Relationship Discovery** — Find and configure relationships
5. **YAML Review** — Review and approve resource configurations
6. **Plan Generation** — Create implementation plan

### Migrating an Existing Endpoint

```bash
/api-platform-migration
```

The AI will guide you through:
1. **Module Selection** — Identify source and target modules
2. **Context Collection** — Analyze endpoints, validations, database schemas
3. **Relationship Discovery** — Find and configure relationships
4. **YAML Review** — Review and approve resource configurations
5. **Plan Generation** — Create implementation, refactoring, and migration plans

### Implementing the Plan

```bash
/api-platform-implementation
```

Provide the path to the planning file when prompted:
```
src/Spryker/Customer/resources/plan/api-planning.md
```

The AI will execute the plan step-by-step with TDD approach.

## What Are Relationships?

Relationships allow clients to request related resources using the `?include=` query parameter:

```bash
# Request customer with addresses included
GET /customers/customer--35?include=addresses

# Request with multiple relationships
GET /customers/customer--35?include=addresses,orders
```

### Generated Configuration

**Parent Resource (Customer):**
```yaml
# customers.resource.yml
resource:
  name: Customers
  includes:
    - relationshipName: addresses
      targetResource: CustomersAddresses
      uriVariableMappings:
        customerReference: customerReference
```

**Child Resource (Addresses):**
```yaml
# customers-addresses.resource.yml
resource:
  name: CustomersAddresses
  includableIn:
    - resource: Customers
      relationshipName: addresses
      uriVariableMappings:
        customerReference: customerReference
```

## Workflow

```mermaid
graph TD
    A[Identify Task] --> B{New or Migration?}
    B -->|New endpoint| C[Run api-platform-planning]
    B -->|Existing Glue endpoint| D[Run api-platform-migration]
    C --> E[Review Context Data]
    D --> E
    E --> F[Approve Relationships]
    F --> G[Review YAML Proposals]
    G --> H[Planning Files Generated]
    H --> I[New Session]
    I --> J[Run api-platform-implementation]
    J --> K[Tests Pass]
    K --> L[Commit & Done]
```

## Supporting Skills

These skills are invoked automatically by the planning and migration skills:

| Skill | Purpose |
|-------|---------|
| `propel-analysis` | Analyze database schemas for entity structure, enums, foreign keys |
| `transfer-analysis` | Analyze transfer definitions for DTO property mapping |
| `api-relationship-discovery` | Discover and configure resource relationships |
| `api-resource-yaml-design` | Design resource and validation YAML files |

## Best Practices

### Before Starting
1. **Understand the target** — Review existing module or define requirements clearly
2. **Check for existing plans** — Look in `src/Spryker/ApiPlatform/resources/plan/`
3. **Start with pilot** — Test with 1 simple module first

### During Planning
1. **Review context carefully** — Approve each phase before continuing
2. **Confirm relationships** — Verify discovered relationships make sense
3. **Check YAML proposals** — Ensure property types and examples are correct
4. **Ask questions** — Clarify anything unclear before plan generation

### During Implementation
1. **Follow TDD** — Let tests guide the implementation
2. **Fix iteratively** — Update YAML based on test feedback
3. **Run Spryker CI** — After each operation implementation
4. **Commit frequently** — After each operation is working

### Common Pitfalls
- Using database IDs instead of unique identifiers (customerReference, sku)
- Skipping relationship discovery phase
- Not validating enum values
- Forgetting to test validation rules
- Using TransactionHelper instead of ConnectionHelper in tests

## Troubleshooting

### "Cannot find module"
- Verify module exists: `ls src/{OrganizationName}/{ModuleName}`
- Check spelling: Module names are case-sensitive
- Look for variations: CustomersRestApi vs Customer

### "Relationship not loading"
- Clear Glue cache: `docker/sdk cli GLUE_APPLICATION=GLUE_STOREFRONT glue cache:clear`
- Verify bi-directional config: Check both `includes` and `includableIn`
- Check resource names match exactly

### "Tests failing"
- Review validation rules in YAML
- Check provider/processor implementation
- Verify test data meets requirements
- Use ConnectionHelper (not TransactionHelper)

### "YAML generation failed"
- Check PropelORM schema exists
- Verify transfer definitions are correct
- Look for missing validation rules
- Review enum field examples

## References

### Documentation
- `src/Spryker/ApiPlatform/resources/docs/Relationships.md`
- `src/Spryker/ApiPlatform/resources/guides/resource-and-validation-schemas.md`
- `src/Spryker/ApiPlatform/resources/guides/testing-guideline.md`

### Skills
- Planning (new APIs): `.claude/skills/api-platform-planning/SKILL.md`
- Migration (existing Glue): `.claude/skills/api-platform-migration/SKILL.md`
- Implementation: `.claude/skills/api-platform-implementation/SKILL.md`

### Project Guidelines
- Coding Standards: `CLAUDE.md`

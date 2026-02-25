# API Relationship Discovery

Discover relationships between API Platform resources and generate `includes`/`includableIn` configuration. Relationships enable clients to request related resources via the `?include=` query parameter in JSON:API format.

## What are Relationships?

Relationships allow clients to request related resources alongside the primary resource:
- `GET /customers/customer--35?include=addresses` — returns customer with addresses included
- `GET /customers/customer--35?include=addresses,orders` — multiple relationships
- `GET /orders?include=items,shipments` — collection with includes

Configuration lives in resource YAML files using `includes` (on parent) and `includableIn` (on child) sections.

## Discovery Strategy

Start with database-level discovery (universal, works for all resources), then optionally augment with old Glue plugin analysis (migration mode only).

### Step 1: Database Foreign Key Analysis (Universal)

Read `.claude/skills/api-platform-meta/propel-analysis.md` for analysis methodology. Identify foreign key relationships in PropelORM schema files.

For each foreign key found:
1. Determine if both entities are (or will be) API resources
2. Identify the property that links resources — prefer unique identifiers (`customerReference`, `sku`) over database IDs (`id_customer`)
3. Determine cardinality:
   - **One-to-many:** Parent has many children (e.g., Customer -> Addresses)
   - **Many-to-one:** Child belongs to parent (e.g., Address -> Customer)
   - **Many-to-many:** Junction table with two FKs

Not all FK relationships should become API relationships. Prioritize:
- Entities commonly requested together
- Entities where the relationship adds clear API value
- Relationships using unique identifiers for linking

### Step 2: Old Glue Plugin Analysis (Migration Mode Only)

**Skip this step when building a new API from scratch.**

When migrating an existing Glue REST API, search for `ResourceRelationshipPluginInterface` implementations:

```
Search pattern: "implements ResourceRelationshipPluginInterface"
Search paths: src/Spryker/*RestApi/src/Spryker/Glue/*/Plugin/
```

Common naming patterns:
- `CustomersToAddressesRelationshipPlugin`
- `OrdersToItemsRelationshipPlugin`

For each plugin found:
- `getRelationshipResourceType()` -> relationship name
- Target resource type
- URI variable passing mechanism (customer reference, order ID, etc.)
- Whether batch loading is used

### Step 3: Existing API Specification Review (Optional)

Check generated specification files for already-documented relationships:

- `src/Generated/GlueStorefront/Specification/spryker_storefront_api.schema.yml`
- `src/Generated/GlueBackend/Specification/spryker_backend_api.schema.yml`

This helps confirm relationships discovered in Steps 1-2.

## N+1 Query Pattern Detection

Identify cases where batch loading improves performance:

| Indicator | Recommendation |
|-----------|---------------|
| Old Glue plugin loads related resources in a loop | Batch loading recommended |
| FK exists and related resource is frequently requested | Batch loading recommended |
| Relationship is one-to-many with potentially large collections | Batch loading recommended |
| Relationship is rarely included or always small | Batch loading optional |

Recommend `BatchLoadableProviderInterface` when batch loading is appropriate:

```
Performance Opportunity: {RelationshipName} relationship is one-to-many and frequently
requested. Consider implementing BatchLoadableProviderInterface in
{ResourceName}{ApiType}Provider to load all related resources in a single query.
```

## Relationship Configuration Generation

### Parent Resource — `includes` Section

```yaml
# src/Spryker/Customer/resources/api/storefront/customers.resource.yml
resource:
  name: Customers
  shortName: customers

  includes:
    - relationshipName: addresses
      targetResource: CustomersAddresses
      uriVariableMappings:
        customerReference: customerReference

    - relationshipName: orders
      targetResource: Orders
      uriVariableMappings:
        customerReference: customerReference
```

### Child Resource — `includableIn` Section

```yaml
# src/Spryker/Customer/resources/api/storefront/customers-addresses.resource.yml
resource:
  name: CustomersAddresses
  shortName: customers-addresses

  includableIn:
    - resource: Customers
      relationshipName: addresses
      uriVariableMappings:
        customerReference: customerReference
```

## URI Variable Mapping Rules

URI variable mappings pass context from parent resource to child provider:

1. Property name on parent maps to URI variable name for child provider
2. Mappings MUST match exactly on both `includes` and `includableIn` sides
3. Common patterns:
   - `customerReference: customerReference`
   - `sku: sku`
   - `orderReference: orderReference`
4. Prefer unique business identifiers over database IDs

## Bi-directional Validation Checklist

Before finalizing relationship configuration, verify:

- [ ] Relationship names match exactly on both parent and child
- [ ] URI variable mappings are identical on both sides
- [ ] `targetResource` matches the actual child resource `name`
- [ ] `resource` in `includableIn` matches the actual parent resource `name`
- [ ] Identifier properties exist on both resources
- [ ] Provider classes handle the URI variables correctly

## Output Format

Present findings to the user before finalizing YAML:

```markdown
## Discovered Relationships

### {ParentResource} -> {ChildResource}
- **Relationship Name:** {name}
- **Target Resource:** {ResourceName}
- **URI Variables:** {property} -> {property}
- **Source:** {How discovered: PropelORM FK / Glue plugin / Both}
- **Cardinality:** {One-to-many / Many-to-one / Many-to-many}
- **Batch Loading:** {Recommended / Optional / Not needed}

### Future Relationship Opportunities
{List relationships discovered but not recommended for this phase}
```

Ask the user to confirm which relationships should be included before generating configuration.

## Adding to Planning File

When used as part of API Platform planning, add a dedicated section to `api-planning.md`:

```markdown
## Relationships

### Implemented Relationships

#### {ParentResource} -> {ChildResource}
- **Configuration:** `?include={relationshipName}`
- **Files:**
  - Parent: `src/{OrganizationName}/{Module}/resources/api/{apiType}/{parent}.resource.yml`
  - Child: `src/{OrganizationName}/{Module}/resources/api/{apiType}/{child}.resource.yml`
- **Testing:** Test `GET /{parent-route}/{id}?include={relationshipName}`
- **Batch Loading:** {Recommendation}

### Future Relationship Opportunities
{Relationships discovered but deferred}
```

## References

- @src/Spryker/ApiPlatform/resources/docs/Relationships.md

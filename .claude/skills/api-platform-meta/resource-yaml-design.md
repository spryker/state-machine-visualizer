# API Resource YAML Design

Design and create API Platform resource (`.resource.yml`) and validation (`.validation.yml`) files. These files are the foundation for API Platform code generation and SwaggerUI specification output.

## File Locations

### Resource YAML

```
src/{OrganizationName}/{ModuleName}/resources/api/{apiType}/{resource-name}.resource.yml
```

- `{apiType}`: `backend` or `storefront` (lowercase)
- `{resource-name}`: plural form, kebab-case (e.g., `customers.resource.yml`, `customers-addresses.resource.yml`)

### Validation YAML

```
src/{OrganizationName}/{ModuleName}/resources/api/{apiType}/{resource-name}.validation.yml
```

Same naming conventions as resource files.

### Multi-Resource Module Naming

When a module contains multiple resources, prefix with the module name:
- `customers.resource.yml`
- `customers-addresses.resource.yml`

Provider and Processor class names follow the same pattern:
- `CustomersStorefrontProvider`
- `CustomersAddressesStorefrontProcessor`

## Resource YAML Structure

```yaml
resource:
  name: Customers                    # PascalCase, plural
  shortName: customers               # lowercase, plural — becomes JSON:API "type" field
  routePrefix: /customers            # URL path prefix

  operations:
    - type: GetCollection            # Available: Get, GetCollection, Post, Patch, Put, Delete
      # operation-specific config if needed

    - type: Get
    - type: Post
    - type: Patch
    - type: Delete

  properties:
    customerReference:
      type: string
      readable: true
      writable: false
      identifier: true
      openapiContext:
        example: "DE--1"

    email:
      type: string
      readable: true
      writable: true
      openapiContext:
        example: "john.doe@example.com"

    salutation:
      type: string
      readable: true
      writable: true
      openapiContext:
        example: "Mr"
        enum:
          - Mr
          - Ms
          - Mrs
          - Dr
```

### Property Rules

| Rule | Details |
|------|---------|
| Every property MUST have `openapiContext.example` | Used in SwaggerUI for runnable examples |
| `identifier: true` on the resource identifier | Typically a reference field, not a database ID |
| `readable`/`writable` must be explicit | Controls which operations expose the property |
| Use unique identifiers over database IDs | `customerReference` over `idCustomer` |

### shortName Convention

Always use **lowercase plural form** for the `shortName` field. This value becomes the `type` field in JSON:API responses and is used for auto-generated request examples.

### Automatic OpenAPI Example Generation

The ClassGenerator automatically constructs JSON:API request examples for Post, Patch, and Put operations by:
1. Using `shortName` as the `type` field
2. Gathering all writable properties with their `openapiContext.example` values
3. Building the complete envelope: `{ "data": { "type": "customers", "attributes": { ... } } }`

Property-level examples are sufficient — manual operation-level examples are rarely needed.

### Manual Example Override (Rare)

Override auto-generated examples only when the default is insufficient:

```yaml
operations:
  - type: Post
    openapiContext:
      requestBody:
        content:
          application/vnd.api+json:
            example:
              data:
                type: customers
                attributes:
                  # custom example
```

## Enum Handling in Resource YAML

When PropelORM analysis identifies enum fields:

1. Add `enum` array in `openapiContext` listing all allowed values
2. Set `example` to one of the allowed values
3. Add a corresponding `Choice` constraint in the validation YAML

```yaml
# Resource YAML
salutation:
  type: string
  readable: true
  writable: true
  openapiContext:
    example: "Mr"
    enum:
      - Mr
      - Ms
      - Mrs
      - Dr
```

```yaml
# Validation YAML
salutation:
  - Choice:
      choices: [Mr, Ms, Mrs, Dr]
      message: "The value {{ value }} is not a valid salutation."
```

## Validation YAML Structure

Only create a validation file when there are actual validation rules to enforce.

```yaml
Customers:
  properties:
    email:
      - NotBlank: ~
      - Email: ~
    firstName:
      - NotBlank: ~
      - Length:
          max: 100
    salutation:
      - Choice:
          choices: [Mr, Ms, Mrs, Dr]
```

### Common Constraints

| Constraint | Usage |
|-----------|-------|
| `NotBlank` | Required fields |
| `Email` | Email format |
| `Length` | String length limits (use `max`, `min`) |
| `Choice` | Enum/allowed values |
| `Regex` | Pattern matching |
| `Type` | Type enforcement |

Constraints are standard Symfony validators. Spryker may provide additional custom constraints — check existing validation files for patterns.

## Provider and Processor Classes

Based on the operations defined in the resource YAML:

- **Provider** (Get, GetCollection): `{ResourceName}{ApiType}Provider.php`
  - Implements `ApiPlatform\State\ProviderInterface`
  - Uses Client (StorefrontApi) or Facade (BackendApi)

- **Processor** (Post, Patch, Put, Delete): `{ResourceName}{ApiType}Processor.php`
  - Implements `ApiPlatform\State\ProcessorInterface`
  - Uses Client (StorefrontApi) or Facade (BackendApi)

File path: `src/Spryker/{ModuleName}/src/Spryker/Glue/{ModuleName}/Api/{ApiType}/Provider|Processor/`

## Workflow

1. Read `.claude/skills/api-platform-meta/propel-analysis.md` for database structure and enum fields
2. Read `.claude/skills/api-platform-meta/transfer-analysis.md` for DTO property mapping
3. Draft resource YAML with all properties, examples, and enum handling
4. Draft validation YAML with applicable constraints
5. Present both proposals to user for review before creating files
6. After approval, create the files and run the code generator

## References

- @src/Spryker/ApiPlatform/resources/guides/resource-and-validation-schemas.md

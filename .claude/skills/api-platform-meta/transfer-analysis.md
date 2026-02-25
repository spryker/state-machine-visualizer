# Spryker Transfer Analysis

Analyze transfer object (DTO) definitions to understand data contracts between modules, property types, and transfer relationships.

## When to Use

- Understanding data contracts between modules
- Module documentation (shared layer)
- Any feature working with Spryker DTOs

## Finding Transfer Files

Transfer definitions are XML files following these path patterns:

```
src/{OrganizationName}/{ModuleName}/src/Spryker/Shared/{ModuleName}/Transfer/*.transfer.xml
```

Common naming conventions:
- `{module_name}.transfer.xml` — core module transfers
- `{module_name}_rest_api.transfer.xml` — REST API specific transfers

Example: `src/Spryker/Customer/src/Spryker/Shared/Customer/Transfer/customer.transfer.xml`

## Transfer Structure

Each transfer XML defines one or more `<transfer>` elements:

```xml
<transfer name="Customer" strict="true">
    <property name="idCustomer" type="int" />
    <property name="customerReference" type="string" />
    <property name="email" type="string" />
    <property name="addresses" type="Address[]" singular="address" />
</transfer>
```

### Property Attributes

| Attribute | Description |
|-----------|-------------|
| `name` | Property name (camelCase) |
| `type` | Type: `string`, `int`, `bool`, `array`, `TransferName`, `TransferName[]` |
| `singular` | Singular form for collection properties (used for add/remove methods) |
| `strict` | On transfer level — when true, accessing unset properties throws exceptions |

## Transfer to OpenAPI Type Mapping

| Transfer Type | OpenAPI Type |
|--------------|-------------|
| `string` | `string` |
| `int` | `integer` |
| `bool` | `boolean` |
| `array` | `object` or `array` (context-dependent) |
| `TransferName` | Nested object (may be separate resource) |
| `TransferName[]` | Array of nested objects (may be relationship) |

### Property Mapping Rules

- Identifier properties (reference, SKU) -> resource IDs
- Internal database IDs (e.g., `idCustomer`) -> do not expose
- Collection properties (e.g., `Address[]`) -> potential `?include=` relationships
- Nested transfers -> potential sub-resources

## Analysis Steps

1. **Find all transfer files** for the module and related modules
2. **Identify the primary transfer** — the one used by Facade/Client for the main entity
3. **List all properties** with types and note which are:
   - Identifiers (reference fields, SKUs)
   - Required fields (cross-reference with PropelORM schema)
   - Collection properties (references to other transfers)
   - Nested transfer properties (embedded transfers)

## Output Format

Present findings to the user as:

```markdown
## Transfer Analysis: {ModuleName}

### Primary Transfer: {TransferName}
**File:** `{path}`
**Used by:** {FacadeInterface/ClientInterface method names}

#### Properties
| Property | Type | Notes |
|----------|------|-------|
| customerReference | string | Identifier |
| email | string | Required field |
| addresses | Address[] | Collection of Address transfers |
| idCustomer | int | Internal database ID |

### Related Transfers
- `Address` — used as collection in Customer
- `CustomerCriteria` — used for filtering
```

Ask the user to confirm findings before using them in downstream tasks.

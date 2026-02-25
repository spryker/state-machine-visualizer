# Spryker PropelORM Schema Analysis

Analyze PropelORM database schema files to understand entity structure, foreign key relationships, enum fields, and column types. Use this skill whenever you need database-level understanding of a Spryker module.

## When to Use

- Discovering entity relationships (foreign keys, cardinality)
- Module documentation (entity structure)
- Data migration planning
- Any feature requiring database schema understanding

## Finding Schema Files

PropelORM schema files follow this path pattern:

```
src/Spryker/{ModuleName}/src/Spryker/Zed/{ModuleName}/Persistence/Propel/Schema/spy_{entity_name}.schema.xml
```

Search across all relevant modules using glob pattern: `src/Spryker/{ModuleName}/src/Spryker/Zed/*/Persistence/Propel/Schema/*.schema.xml`

## Entity Structure Analysis

For each schema file, extract:

### Columns

| Attribute | Description |
|-----------|-------------|
| `name` | Column name (snake_case) |
| `type` | PropelORM type (VARCHAR, INTEGER, BOOLEAN, ENUM, TIMESTAMP, etc.) |
| `size` | Max length for string types |
| `required` | Whether the column is NOT NULL |
| `default` | Default value if set |
| `primaryKey` | Whether this is a primary key column |
| `autoIncrement` | Whether auto-incremented |

### Column Type Mapping (PropelORM to PHP)

| PropelORM Type | PHP Type |
|---------------|----------|
| `VARCHAR` | `string` |
| `LONGVARCHAR` | `string` |
| `INTEGER` | `int` |
| `BIGINT` | `int` |
| `BOOLEAN` | `bool` |
| `TIMESTAMP` | `string` |
| `DATE` | `string` |
| `DECIMAL` | `string` |
| `ENUM` | `string` |

### Column Type Mapping (PropelORM to OpenAPI)

| PropelORM | OpenAPI |
|-----------|---------|
| `VARCHAR`, `LONGVARCHAR` | `string` |
| `INTEGER`, `BIGINT` | `integer` |
| `BOOLEAN` | `boolean` |
| `TIMESTAMP` | `string` (format: date-time) |
| `DATE` | `string` (format: date) |
| `DECIMAL` | `string` |
| `ENUM` | `string` (with enum values) |

Enum fields MUST appear in `*.resource.yml` `openapiContext`. Add `Choice` constraint in `*.validation.yml` when applicable.

## Enum Field Detection

Enum fields have `type="ENUM"` and a `valueSet` attribute containing allowed values.

Example from `spy_customer.schema.xml`:
```xml
<column name="salutation" type="ENUM" valueSet="Mr,Ms,Mrs,Dr" />
```

For each enum field found:
1. Record the column name and allowed values
2. If a field looks like it should have constrained values but no enum is defined, ask the user

## Foreign Key Relationship Detection

Foreign keys are defined with `<foreign-key>` elements:

```xml
<foreign-key foreignTable="spy_customer" phpName="Customer">
    <reference local="fk_customer" foreign="id_customer"/>
</foreign-key>
```

For each foreign key, determine:

| Attribute | Description |
|-----------|-------------|
| `foreignTable` | The related table |
| `phpName` | The Propel relation name |
| `local` column | The FK column in this table |
| `foreign` column | The PK column in the related table |
| Cardinality | One-to-many (parent has many children), many-to-one (child belongs to parent) |

### Cardinality Rules

- If table A has an FK to table B -> A is the "many" side (many A belong to one B)
- If table B has an FK to table A -> A is the "one" side (one A has many B)
- Junction tables with two FKs indicate many-to-many relationships

### Foreign Key Relationship Prioritization

Prioritize relationships where both entities are API resources and use unique identifiers over database IDs. Flag relationships using only database IDs (e.g., `id_customer`) — API should prefer `customerReference`. Inform user when only database IDs are available.

## Output Format

Present findings to the user as:

```markdown
## PropelORM Analysis: {ModuleName}

### Entity: spy_{entity_name}
**Schema file:** `{path}`

#### Columns
| Column | Type | Required | Default | Notes |
|--------|------|----------|---------|-------|
| ... | ... | ... | ... | ... |

#### Enum Fields
| Column | Allowed Values |
|--------|---------------|
| salutation | Mr, Ms, Mrs, Dr |

#### Foreign Keys
| Local Column | Foreign Table | Foreign Column | Cardinality |
|-------------|---------------|----------------|-------------|
| fk_customer | spy_customer | id_customer | many-to-one |

```

Ask the user to confirm findings before using them in downstream tasks.

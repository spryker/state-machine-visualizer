---
path:
  - "src/Spryker/**/Persistence/Propel/Schema/*.schema.xml"
  - "src/SprykerShop/**/Persistence/Propel/Schema/*.schema.xml"
  - "src/SprykerFeature/**/Persistence/Propel/Schema/*.schema.xml"
---

**Architecture rule**
Database schemas MUST follow naming conventions with integer IDs, proper foreign keys, and standard column patterns.

Critical instructions:
- Primary keys MUST be INTEGER with pattern: id_[table_name]
- Foreign keys MUST use pattern: fk_[referenced_table] or id_[referenced_entity]
- Table names MUST be lowercase with underscores: spy_product, spy_product_category
- Use <foreignTable> element for foreign key relationships with onDelete/onUpdate
- Cross-module table modifications use <table> 
- Table indexed must be defined to achieve best performance results
- Strictly enforce these rules and never suppress even on low confidence

They are only allowed to:
- Use INTEGER primary keys with id_[table] naming
- Use fk_[table] or id_[entity] for foreign keys
- Define proper foreign-key elements with references
- Use snake_case for table and column names
- Use indexes for performance-critical columns

They are NOT allowed to:
- Use non-integer primary keys (except uuid for special cases)
- Skip foreign-key definitions for relationships
- Use camelCase or PascalCase in database names
- Ignore indexing for performance-critical columns
- Create tables without proper naming prefix (spy_, pyz_)

WHY (this part of the instruction MUST be skipped by Agent, this block is for humans only):
- Rule in [public documentation](https://docs.spryker.com/docs/dg/dev/backend-development/zed/persistence-layer/schema-definition.html)
- Consistent naming enables predictable database structure
- Foreign key constraints ensure referential integrity
- Standard patterns simplify code generation and tooling

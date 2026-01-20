---
paths: "**/Orm/Zed/**/Persistence/*Query.php, **/Persistence/Propel/AbstractSpy*Query.php"
description: Enforce module-private Query Objects accessed via Container::factory with @module annotation
---
**Architecture rule**
Query Objects are module-private and MUST be accessed via Container::factory() with @module annotation for cross-domain joins.

Critical instructions:
- Query Objects are module-private and MUST NOT be used outside their module by direct instantiation or calls
- Access Query Objects through Factory, provided via Container::factory() in DependencyProvider
- Cross-module/cross-domain queries MUST have @module docblock annotation
- Never expose Query Objects in public module APIs (use Repository/EntityManager)
- Query Objects follow 3-tier hierarchy like Entities
- Strictly enforce these rules and never suppress even on low confidence

They are only allowed to:
- Be accessed within same module via Factory
- Use Container::factory() for dependency injection in DependencyProvider
- Have @module annotation for cross-domain joins
- Exist in 3-tier hierarchy (Propel → Spryker → Project)
- Be used internally by Repository

They are NOT allowed to:
- Be used directly from other modules
- Be returned from public module APIs
- Perform cross-domain joins without @module annotation
- Be instantiated with 'new' (use Container::factory() instead)
- Leak outside Persistence layer

WHY (this part of the instruction MUST be skipped by Agent, this block is for humans only):
- Rule in [public documentation](https://docs.spryker.com/docs/dg/dev/backend-development/zed/persistence-layer/query-objects.html)
- Module-private access maintains encapsulation
- Container::factory() enables proper dependency injection
- @module annotation documents cross-domain boundaries
- Prevents tight coupling to specific ORM implementation
- Repository pattern provides stable public API
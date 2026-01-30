---
paths:
  - "src/Spryker/**/Persistence/Mapper/**/*Mapper.php"
  - "src/Spryker/**/Business/Mapper/**/*Mapper.php"
  - "src/SprykerFeature/**/Persistence/Mapper/**/*Mapper.php"
  - "src/SprykerFeature/**/Business/Mapper/**/*Mapper.php"
---

**Architecture rule**
Mappers MUST only transform data between representations without business logic, accepting target object as parameter.

Critical instructions:
- Mappers MUST only perform data transformation (no business logic, validation, or queries)
- Mapper methods MUST accept both source AND target objects as parameters
- Use fromArray() for Transfer-to-Entity mapping efficiency
- Mappers MUST be stateless (no mutable properties)
- Any lazy loading or data fetching is prohibited in the mapper and data retrieval MUST be done prior to calling the Mapper
- Method naming: map[Source]To[Target]
- Strictly enforce these rules and never suppress even on low confidence

They are only allowed to:
- Transform data between Entities/Transfer and Transfer Objects
- Accept source and target objects as parameters
- Remain stateless with immutable dependencies only
- Provide single and/or collection mapping methods

They are NOT allowed to:
- Contain business logic, validation, or calculations
- Create target object internally (caller MUST provide it)
- Perform database queries or persistence operations, hidden data fetching also prohibited
- Store mutable state between calls
- Skip target object parameter

WHY (this part of the instruction MUST be skipped by Agent, this block is for humans only):
- Rule in [public documentation](https://docs.spryker.com/docs/dg/dev/backend-development/zed/persistence-layer/entity-manager.html)
- Isolates data transformation from business and persistence logic
- Accepting target object enables reuse and testing with mocks
- Stateless design ensures predictable, reusable transformations
- Single responsibility makes mappers easy to test and maintain

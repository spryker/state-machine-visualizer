---
paths:
  - "src/Spryker/**/Persistence/*Repository.php"
  - "src/SprykerShop/**/Persistence/*Repository.php"
  - "src/SprykerFeature/**/Persistence/*Repository.php"
---

**Architecture rule**
Repositories are read-only gateways to persistence and MUST only retrieve data without write operations or business logic.

Critical instructions:
- Repository methods MUST only perform read operations (find*, get*, has*, count* ...)
- All return types MUST be Transfer Objects, primitives - never Propel Entities
- Repository MUST NOT contain business logic, validation, or complex transformations
- Repository methods are module-private and MUST NOT be called from other modules
- Use Mapper to convert Entities to Transfer Objects
- Strictly enforce these rules and never suppress even on low confidence

They are only allowed to:
- Define read-only methods (find*, get*, has*, count* ...)
- Return Transfer Objects, collections, primitives
- Use Mapper for Entity to Transfer conversion
- Access Query Objects through factory
- Perform data retrieval

They are NOT allowed to:
- Perform write operations (save, update, delete)
- Return Propel Entity objects outside Persistence layer
- Contain business logic or validation
- Be called directly from other modules
- Perform complex calculations

WHY (this part of the instruction MUST be skipped by Agent, this block is for humans only):
- Rule in [public documentation](https://docs.spryker.com/docs/dg/dev/backend-development/zed/persistence-layer/repository.html)
- Enforces read-only access for clear separation of concerns
- Provides clean API without exposing database implementation
- Returns Transfer Objects to maintain layer separation
- Prevents accidental data modifications in read operations

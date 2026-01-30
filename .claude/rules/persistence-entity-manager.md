---
paths:
  - "src/Spryker/**/Persistence/*EntityManager.php"
  - "src/SprykerShop/**/Persistence/*EntityManager.php"
  - "src/SprykerFeature/**/Persistence/*EntityManager.php"
---

**Architecture rule**
EntityManager is write-only gateway to persistence and MUST only perform data modification without read operations or business logic.

Critical instructions:
- All parameters and return types MUST be Transfer Objects — never Propel Entities
- EntityManager MUST NOT contain business logic, validation, or complex transformations
- EntityManager accessible ONLY from Business layer, never from other modules
- Use Mapper to convert Transfer Objects to Entities before persistence
- Always return persisted Transfer Object with generated IDs populated
- Strictly enforce these rules and never suppress even on low confidence

They are only allowed to:
- Define write-only public methods (create*, update*, delete*, save*)
- Accept and return Transfer Objects only
- Use Mapper for Transfer to Entity conversion
- Perform data base operations on Entities
- Populate generated IDs back to Transfer Objects

They are NOT allowed to:
- Accept or return Propel Entities in public methods
- Contain business logic or validation
- Be called from other modules
- Introduce public methods for queries or data retrieval

WHY (this part of the instruction MUST be skipped by Agent, this block is for humans only):
- Rule in [public documentation](https://docs.spryker.com/docs/dg/dev/backend-development/zed/persistence-layer/entity-manager.html)
- Centralizes write operations for easier maintenance
- Enforces data integrity through single modification point
- Works exclusively with Transfer Objects for type safety
- Keeps write logic separate from read logic (Repository)
- Enables transaction management at single point

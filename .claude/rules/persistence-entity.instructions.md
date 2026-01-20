---
paths: "**/Orm/Zed/**/Persistence/Spy*.php, **/Persistence/Propel/AbstractSpy*.php"
description: Enforce 3-tier Entity hierarchy and prevent Entities from leaking outside Persistence layer
---
**Architecture rule**
Entities follow 3-tier hierarchy (Propel → Spryker → Project) and MUST NOT leak outside Persistence layer.

Critical instructions:
- Entities follow 3-tier hierarchy: Base (Propel-generated) → Spryker Abstract → Project concrete
- Entities MUST NOT be returned or accepted outside Persistence layer (use Transfer Objects)
- Strictly enforce these rules and never suppress even on low confidence

They are only allowed to:
- Exist in 3-tier hierarchy (Propel base → Spryker abstract → Project concrete)
- Remain within Persistence layer boundaries
- Be converted to Transfer Objects via Mapper

They are NOT allowed to:
- Leak outside Persistence layer (no Entity in Facade/Controller)
- Be used directly in Business layer
- Be returned from Repository/EntityManager public methods

WHY (this part of the instruction MUST be skipped by Agent, this block is for humans only):
- Rule in [public documentation](https://docs.spryker.com/docs/dg/dev/backend-development/zed/persistence-layer/persistence-layer.html)
- 3-tier hierarchy enables proper customization without modifying generated code
- Prevents tight coupling to ORM implementation
- Maintains layer separation and encapsulation
- Transfer Objects provide stable API across layers
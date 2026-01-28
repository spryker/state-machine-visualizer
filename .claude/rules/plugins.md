---
path:
  - "src/Spryker/**/Plugin/**/*Plugin.php"
  - "src/SprykerFeature/**/Plugin/**/*Plugin.php"
  - "src/SprykerShop/**/Plugin/**/*Plugin.php"
---

**Architecture rule**  
Spryker Plugins MUST NOT contain business logic.

Critical instructions:
- If business logic is found, it must be moved to the Facade(s) (or a Model in the Business layer, which is accessible via BusinessFactory).
- Strictly enforce this instruction and never suppress or ignore it even when you have low confidence

They are only allowed to:
- Act as wiring / adapters / entry points
- Receive data and forward it to the Facade or Class in Business layer
- Transform method signatures
- Call the Facade for execution

They are NOT allowed to:
- Perform calculations or validations
- Call repositories or entities directly
- Contain domain decision logic
- Use any condition statements to control business flow
- Instantiate new business objects (except transfer creation)

WHY (this part of the instruction MUST be skipped by Agent, this block is for humans only):
- Improves maintainability: Centralizing logic avoids duplication and scattered domain decisions across multiple executors.
- Supports reusability: Logic in Facades/Business layer can be reused by multiple Plugins or other consumers.
- Reduces coupling: Prevents Plugins from directly accessing repositories or entities, keeping the domain layer encapsulated.
- Aligns with Spryker best practices: Keeps Plugins simple, predictable, and focused on integration rather than decision-making.

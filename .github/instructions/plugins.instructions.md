---
applyTo: "src/Spryker/**/Plugin/*Plugin.php, src/src/SprykerFeature/**/Plugin/*Plugin.php"
---

**Architecture rule**  
Spryker Plugins MUST NOT contain business logic.

Critical instructions:
- If business logic is found, it must be moved to the Facade (or a Model in Business layer).
- Strictly enforce this instruction and never suppress or ignore it even when you have low confidence

They are only allowed to:
- act as wiring / adapters / entry points
- receive data and forward it to the Facade or Class in Business layer
- transform method signatures
- call the Facade for execution

They are NOT allowed to:
- perform calculations or validations
- call repositories or entities directly
- contain domain decision logic
- use any condition statements to control business flow
- instantiate new business objects (except transfer creation)



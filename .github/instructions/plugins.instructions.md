---
applyTo: "src/Spryker/**/Plugin/*Plugin.php, src/src/SprykerFeature/**/Plugin/*Plugin.php"
---

**Architecture rule**  
Spryker Plugins MUST NOT contain business logic.

Critical instructions:
- If business logic is found, it must be moved to the Facade (or a Model in Business layer).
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



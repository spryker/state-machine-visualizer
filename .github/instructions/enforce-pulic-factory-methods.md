---
applyTo: "src/Spryker/**/*Factory.php"
---

**Architecture rule**
All methods in Core Factories MUST be declared public by default

Critical instructions:
- Every method in a Factory class must be public, regardless of whether it is currently used internally or externally
- Strictly enforce this rule — no exceptions, even for internal-only methods
- Private or protected factory methods are not allowed

They are only allowed to:
- define public methods returning dependencies, services, or other objects
- Use constants

They are NOT allowed to:
- declare private or protected methods for dependency creation
- restrict visibility based on current usage patterns or assumptions



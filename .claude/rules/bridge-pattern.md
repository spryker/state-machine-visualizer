---
paths:
  - "src/Spryker/**/Dependency/**/*Bridge.php"
  - "src/Spryker/**/Dependency/**/*Interface.php"
  - "src/SprykerShop/**/Dependency/**/*Bridge.php"
  - "src/SprykerFeature/**/Dependency/**/*Bridge.php"
---

**Architecture rule**
Bridges MUST encapsulate cross-module dependencies with interface-based contracts for module independence.

Critical instructions:
- New Bridge classes MUST NOT be created, only changes to the existing Bridge classes are allowed.
- Every Bridge MUST have a corresponding Interface (without "Bridge" suffix)
- Bridge naming pattern: [Consumer]To[Provider][Component]Bridge implements [Consumer]To[Provider][Component]Interface
- Bridges MUST only delegate to the wrapped Facade/Client/Service without logic
- Interface defines the contract, Bridge provides the implementation
- Strictly enforce these rules and never suppress even on low confidence

They are only allowed to:
- Wrap a single Facade, Client, or Service
- Delegate method calls to wrapped component
- Implement the corresponding interface

They are NOT allowed to:
- Contain business logic or calculations
- Include "Bridge" suffix in interface name
- Wrap multiple facades or mix component types
- Modify behavior beyond simple delegation
- Skip interface definition

WHY (this part of the instruction MUST be skipped by Agent, this block is for humans only):
- Rule in [public documentation](https://docs.spryker.com/docs/dg/dev/architecture/architectural-convention.html#bridge)
- Ensures module independence through dependency encapsulation
- Enables clear declaration of external dependencies for module isolation
- Supports ability to change or version external dependencies without breaking consumers

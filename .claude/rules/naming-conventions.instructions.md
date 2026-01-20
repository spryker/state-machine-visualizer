---
paths: "**/*.php"
description: Enforce strict naming conventions with component suffixes and verb-noun method patterns
---
**Architecture rule**
All components MUST follow strict naming conventions identifying architectural role, layer, and purpose.

Critical instructions:
- Component names MUST include appropriate suffix (Facade, Factory, Repository, Controller, Plugin, etc.)
- Interface names MUST be implementation + "Interface" (ProductReader → ProductReaderInterface)
- Bridge interfaces MUST NOT contain "Bridge" suffix (only implementation has it)
- Method names MUST follow verb+noun pattern (find*, get*, create*, update*, delete*, has*, is*)
- Factory methods MUST use create* (new instance) or get* (shared dependency) prefixes
- Transfer names MUST be singular + "Transfer" suffix
- Controller public actions MUST have "Action" suffix
- Constants MUST use SCREAMING_SNAKE_CASE
- Boolean properties MUST start with is/has/can prefix
- ID properties MUST start with "id" prefix
- Strictly enforce these rules and never suppress even on low confidence

They are only allowed to:
- Use standard component suffixes (Facade, Factory, Repository, etc.)
- Follow verb+noun method naming (findProductById, createProduct)
- Use create*/get* for factory methods
- Use SCREAMING_SNAKE_CASE for constants
- Use is/has/can for boolean properties
- Use id prefix for identifiers

They are NOT allowed to:
- Omit required component suffixes
- Use non-standard suffixes or prefixes
- Name methods without clear verbs
- Use lowercase or mixed case for constants
- Skip is/has/can prefix on booleans
- Skip id prefix on identifiers
- Use "Bridge" suffix on interfaces

WHY (this part of the instruction MUST be skipped by Agent, this block is for humans only):
- Rule in [public documentation](https://docs.spryker.com/docs/dg/dev/architecture/architectural-convention.html)
- Makes code self-documenting through clear, consistent names
- Enables IDE autocomplete and navigation via predictable patterns
- Enforces architectural boundaries by making layer explicit
- Prevents naming collisions through standardized suffixes
- Communicates component lifecycle (find vs get, create vs update)
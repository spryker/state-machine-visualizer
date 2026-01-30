---
paths:
  - "src/Spryker/**/Business/**/*Expander.php"
  - "src/SprykerShop/**/Business/**/*Expander.php"
  - "src/SprykerFeature/**/Business/**/*Expander.php"
---

**Architecture rule**
Expanders MUST enrich Transfer Objects by modifying and returning the same instance without heavy computation.

Critical instructions:
- Expanders MUST return the modified input Transfer Object (not void or new instance)
- Expanders MUST be stateless (no mutable properties)
- Expanders MUST handle missing data gracefully (return unchanged if data unavailable)
- Often used with plugin pattern for extensibility
- Strictly enforce these rules and never suppress even on low confidence

They are only allowed to:
- Modify input Transfer Object and return it
- Remain stateless with immutable dependencies only
- Delegate to Facades, Models, Clients or Services  for fetching related data
- Handle null/missing data gracefully

They are NOT allowed to:
- Return void or new Transfer instances
- Store mutable state between calls
- Fail when related data is missing
- Create circular expansion dependencies

WHY (this part of the instruction MUST be skipped by Agent, this block is for humans only):
- Rule in [public documentation](https://docs.spryker.com/docs/dg/dev/backend-development/data-manipulation/data-enrichment.html)
- Implements Open/Closed Principle through plugin-based extensibility
- Enables step-by-step data enhancement pipelines
- Separates data enrichment from core business logic
- Supports project-level extensions without modifying core code

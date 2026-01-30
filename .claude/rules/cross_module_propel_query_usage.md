---
paths:
  - "src/Spryker/**/Persistence/*Repository.php"
  - "src/SprykerShop/**/Persistence/*Repository.php"
  - "src/SprykerFeature/**/Persistence/*Repository.php"
---

**Architecture rule**
Cross-module Propel queries MUST explicitly declare involved modules using @module annotations

Critical instructions:
- If a cross-module table (table that was introduced in another module) is joined, the module must be listed using @module in the PHPDoc block
- Strictly enforce this rule and never suppress or ignore it even when you have low confidence.
- Missing or incorrect module annotations MUST be fixed before continuing.

They are only allowed to:
- Join or reference tables defined in other modules if annotated via @module
- Clarify ownership of each foreign table used within the query
- Document all participating external modules for auditing and dependency visibility

They are NOT allowed to:
- Implicitly rely on foreign tables without declaring the @module
- Hide cross-module dependencies
- Bypass module boundaries without @module in the PHPDoc block

WHY (this part of the instruction MUST be skipped by Agent, this block is for humans only):
 - Rule justification [RFC](https://spryker.atlassian.net/wiki/spaces/RFC/pages/258015310/INTEGRATED+RFC+Cross+module+Propel+query+usage)
 - Rule in [public documentation](https://docs.spryker.com/docs/dg/dev/architecture/architectural-convention.html#query-object)

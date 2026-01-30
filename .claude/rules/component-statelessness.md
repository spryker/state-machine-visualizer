---
paths:
  - "src/Spryker/**/Business/**/*.php"
  - "src/Spryker/**/Communication/**/*.php"
  - "src/Spryker/Service/**/*.php"
  - "src/Spryker/Client/**/*.php"
  - "src/SprykerShop/**/Business/**/*.php"
  - "src/SprykerShop/**/Communication/**/*.php"
  - "src/SprykerShop/Service/**/*.php"
  - "src/SprykerShop/Client/**/*.php"
  - "src/SprykerFeature/**/Business/**/*.php"
  - "src/SprykerFeature/**/Communication/**/*.php"
  - "src/SprykerFeature/Service/**/*.php"
  - "src/SprykerFeature/Client/**/*.php"
---

**Architecture rule**
Business models, Services, and Client components MUST be stateless with no mutable properties between method calls.

Critical instructions:
- Components MUST NOT store mutable state between method calls
- All data MUST be passed through method parameters and returned as results
- Only immutable dependencies injected via constructor are allowed as properties
- Method results MUST NOT depend on call order
- Services MUST be completely stateless (shared across all layers)
- Caching MUST be at infrastructure level (Repository), not in business models
- Strictly enforce these rules and never suppress even on low confidence

They are only allowed to:
- Store immutable dependencies injected through constructor
- Pass all operational data through method parameters
- Return all results from methods
- Store immutable configuration from Config
- Define methods callable in any order

They are NOT allowed to:
- Store mutable state in properties that change between calls
- Create methods whose behavior depends on previous calls
- Use static properties for mutable state
- Implement caching logic in business models
- Require specific call order to function

WHY (this part of the instruction MUST be skipped by Agent, this block is for humans only):
- Rule in [public documentation](https://docs.spryker.com/docs/dg/dev/architecture/architectural-convention.html)
- Ensures predictable, deterministic behavior (same inputs = same outputs)
- Enables easy testing without complex setup/teardown
- Provides thread-safety for concurrent execution
- Eliminates hidden dependencies and temporal coupling
- Supports code reusability across different contexts

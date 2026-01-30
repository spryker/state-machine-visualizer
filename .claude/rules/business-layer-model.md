---
paths:
  - "src/Spryker/Zed/**/Business/**/*.php"
  - "src/Spryker/Client/**/*.php"
  - "src/Spryker/Service/**/*.php"
  - "src/SprykerShop/Zed/**/Business/**/*.php"
  - "src/SprykerShop/Client/**/*.php"
  - "src/SprykerShop/Service/**/*.php"
  - "src/SprykerFeature/Zed/**/Business/**/*.php"
  - "src/SprykerFeature/Client/**/*.php"
  - "src/SprykerFeature/Service/**/*.php"
---

**Architecture rule**
Business models MUST follow Single Responsibility Principle and only depend on same-module components or injected Facades.

Critical instructions:
- Each Business model MUST have single, well-defined responsibility with clear class name reflecting that responsibility
- Business models MUST NOT directly access models from other modules, but use constructor injection for this purpose
- Business models MUST be stateless with no mutable properties
- Complex operations MUST be split into focused, composable models or methods with clear responsibility
- Strictly enforce these rules and never suppress even on low confidence

They are only allowed to:
- Implement single business capability
- Use constructor injection for dependencies
- Use Repository/EntityManager from the same module
- Use injected Facades/Bridges for cross-module dependencies
- Delegate to other Business models in same module
- Remain stateless with immutable dependencies only

They are NOT allowed to:
- Handle multiple unrelated responsibilities
- Directly access other modules Business models
- Call other modules Facades directly (Dependency provider + Factory MUST be used instead)
- Store mutable state between method calls
- Mix multiple concerns in one class

WHY (this part of the instruction MUST be skipped by Agent, this block is for humans only):
- Rule in [public documentation](https://docs.spryker.com/docs/dg/dev/backend-development/zed/business-layer/business-models.html)
- Ensures Single Responsibility Principle for maintainability
- Maintains clear module boundaries and prevents coupling
- Enables code reuse through composable models
- Prevents god objects and tangled dependencies

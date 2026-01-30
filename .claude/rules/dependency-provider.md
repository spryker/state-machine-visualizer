---
paths:
  - "src/Spryker/**/*DependencyProvider.php"
  - "src/SprykerShop/**/*DependencyProvider.php"
  - "src/SprykerFeature/**/*DependencyProvider.php"
---

**Architecture rule**
DependencyProviders MUST use late-binding closures for all dependencies and organize by layer with descriptive constants.

Critical instructions:
- ALL dependencies MUST be wrapped in late-binding closures (function(Container $container) { return ...; })
- Each layer MUST have its own provide method (provideBusinessLayerDependencies, providePersistenceDependencies, etc.)
- Dependency constants MUST be descriptive (FACADE_CATEGORY, CLIENT_STORAGE, PLUGINS_PRODUCT_EXPANDER)
- MUST call parent provide methods (parent::provideBusinessLayerDependencies($container))
- Strictly enforce these rules and never suppress even on low confidence

They are only allowed to:
- Define public constants for dependency keys in SCREAMING_SNAKE_CASE
- Wrap dependencies in late-binding closures
- Use Container::factory() for Query Objects
- Organize dependencies by layer (Business, Persistence, Communication)
- Call parent provide methods
- Return modified Container

They are NOT allowed to:
- Instantiate dependencies directly without closure
- Use $container->set() without closure wrapper
- Skip parent provide method calls in provide... methods
- Mix dependencies from different layers in one method
- Use non-descriptive or ambiguous constant names

WHY (this part of the instruction MUST be skipped by Agent, this block is for humans only):
- Rule in [public documentation](https://docs.spryker.com/docs/dg/dev/backend-development/zed/dependency-provider.html)
- Late-binding closures enable lazy initialization for performance reasons
- Proper layer organization maintains clear architectural boundaries
- Descriptive constants make dependencies self-documenting
- Parent calls ensure proper inheritance chain

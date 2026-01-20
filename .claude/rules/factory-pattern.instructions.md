---
paths: "**/Zed/**/Business/*BusinessFactory.php, **/Zed/**/Communication/*CommunicationFactory.php, **/Zed/**/Persistence/*PersistenceFactory.php, **/Client/**/*Factory.php, **/Service/**/*ServiceFactory.php"
description: Enforce all Factory methods to be public with create/get prefixes and no business logic
---
**Architecture rule**
Factories MUST have all methods public and only create objects using create*/get* prefixes without business logic.

Critical instructions:
- ALL Factory methods MUST be public (no private/protected methods)
- Factory methods MUST be prefixed with create* (new instance) or get* (shared dependency)
- Factories MUST NOT contain business logic, only object instantiation
- Use getProvidedDependency() to retrieve from DependencyProvider
- Constructor injection for dependencies, never property assignment in methods
- Strictly enforce these rules and never suppress even on low confidence

They are only allowed to:
- Define public create* methods (return new instances)
- Define public get* methods (return shared dependencies)
- Use getProvidedDependency() for DependencyProvider dependencies
- Use constructor injection for dependencies
- Create Mappers, Models, Expanders, etc.

They are NOT allowed to:
- Define private or protected methods
- Contain business logic or calculations
- Use method prefixes other than create*/get*
- Perform data transformations

WHY (this part of the instruction MUST be skipped by Agent, this block is for humans only):
- Rule in [RFC](https://spryker.atlassian.net/wiki/spaces/RFC/pages/135102465/INTEGRATED+RFC+Public+methods+in+Core+Factories) and [public documentation](https://docs.spryker.com/docs/dg/dev/architecture/architectural-convention.html#factory)
- Public methods enable project-level extension without overriding entire factory
- Clear create*/get* pattern communicates instantiation strategy
- No business logic keeps factories focused on object creation
- Constructor injection ensures all dependencies are available
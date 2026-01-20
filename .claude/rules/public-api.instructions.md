---
paths: "**/Zed/**/Business/*Facade.php, **/Zed/**/Business/*FacadeInterface.php, **/Client/**/*Client.php, **/Client/**/*ClientInterface.php, **/Service/**/*Service.php, **/Service/**/*ServiceInterface.php"
description: Enforce Public API methods to only accept and return Transfer Objects with @api documentation
---
**Architecture rule**
Public API (Client, Facade, Service) is an entry points for modules and MUST only accept/return Transfer Objects usually request/response transfer Collections.

Critical instructions:
- Public API methods MUST accept and return only Transfer Objects usually request/response transfer Collections
- Every Public API class MUST have a corresponding Interface class
- All Facade methods MUST have complete @api documentation
- Facades MUST only delegate to Business layer models via Factory
- Strictly enforce these rules and never suppress even on low confidence

They are only allowed to:
- Accept and return only Transfer Objects usually request/response transfer Collections
- Delegate to Business layer models via getFactory()
- Define @api annotated methods with full documentation
- Implement corresponding FacadeInterface

They are NOT allowed to:
- Accept or return Entity objects, Query objects, or native types (int, string, bool, float, array)
- Contain business logic (delegate to Business layer models instead)
- Directly call other module's Facades
- Have public methods without @api annotation
- Skip FacadeInterface definition

WHY (this part of the instruction MUST be skipped by Agent, this block is for humans only):
- Rule in [public documentation](https://docs.spryker.com/docs/dg/dev/backend-development/zed/business-layer/facade/facade.html)
- Ensures clear, documented public APIs for each module
- Maintains proper encapsulation of implementation details
- Enables backward compatibility and version management through stable APIs
- Supports testability through well-defined interfaces
- Prevents tight coupling between modules through Transfer Objects
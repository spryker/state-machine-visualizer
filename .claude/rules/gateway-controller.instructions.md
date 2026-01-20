---
paths: "**/Zed/**/Communication/Controller/GatewayController.php"
description: Enforce RPC pattern with single Transfer Object parameter and Transfer Object return
---
**Architecture rule**
Gateway Controllers implement RPC pattern accepting single Transfer Object and returning Transfer Object or null.

Critical instructions:
- Gateway actions MUST accept exactly ONE Transfer Object parameter
- Gateway actions MUST return Transfer Object or null (never primitives/arrays/void)
- Gateway actions MUST only delegate to Facade (no business logic)
- Gateway MUST extend AbstractGatewayController
- Strictly enforce these rules and never suppress even on low confidence

They are only allowed to:
- Accept single Transfer Object as parameter
- Return Transfer Object or null
- Delegate to Facade only
- Extend AbstractGatewayController
- Use business-oriented action names

They are NOT allowed to:
- Accept multiple parameters or primitive types
- Return primitives, arrays, or void
- Contain business logic or validation
- Access Repository/EntityManager directly

WHY (this part of the instruction MUST be skipped by Agent, this block is for humans only):
- Rule in [public documentation](https://docs.spryker.com/docs/dg/dev/backend-development/client/use-and-configure-redis-as-a-key-value-storage.html#client-to-zed-connection)
- Provides secure, type-safe RPC boundary for Client-to-Zed communication
- Single Transfer parameter ensures serializable contract across network
- Transfer return enforces serialization contract
- Supports distributed architecture where Client and Zed may be on different machines
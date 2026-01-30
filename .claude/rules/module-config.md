---
paths:
  - "src/Spryker/Shared/**/*Constants.php"
  - "src/Spryker/Shared/**/*Config.php"
  - "src/Spryker/Zed/**/*Config.php"
  - "src/Spryker/Client/**/*Config.php"
  - "src/Spryker/Service/**/*Config.php"
  - "src/Spryker/Yves/**/*Config.php"
  - "src/SprykerShop/Shared/**/*Constants.php"
  - "src/SprykerShop/Shared/**/*Config.php"
  - "src/SprykerShop/Yves/**/*Config.php"
  - "src/SprykerFeature/Shared/**/*Constants.php"
  - "src/SprykerFeature/Shared/**/*Config.php"
  - "src/SprykerFeature/Zed/**/*Config.php"
  - "src/SprykerFeature/Client/**/*Config.php"
  - "src/SprykerFeature/Service/**/*Config.php"
  - "src/SprykerFeature/Yves/**/*Config.php"
---

**Architecture rule**
Environment configuration constants MUST be in Shared layer with @api annotations and Config classes MUST provide default values.

Critical instructions:
- Environment constants MUST be defined in Shared/[Module]/[Module]Constants.php
- All constants MUST have @api annotation for public contract
- Config get* methods MUST provide default values
- Shared Config is accessible from all layers (Zed, Client, Yves, Service)
- Layer-specific Config classes should extend Shared Config when needed
- Strictly enforce these rules and never suppress even on low confidence

They are only allowed to:
- Define constants in Shared/[Module]/[Module]Constants.php
- Annotate constants with @api
- Provide get*() methods with default values in Config
- Use getConfig() to access configuration values
- Override default values at project level
- Use Shared Constants in Layer-specific Config
- Use Layer-specific Config to retrieve project configuration set with help of environment variables

They are NOT allowed to:
- Skip @api annotation on constants
- Create get*() methods without default values
- Hardcode environment-specific values in constants
- Access Config directly from Business models (inject through constructor instead)

WHY (this part of the instruction MUST be skipped by Agent, this block is for humans only):
- Rule in [public documentation](https://docs.spryker.com/docs/dg/dev/backend-development/data-manipulation/configuration-management.html)
- Shared layer placement enables cross-layer configuration access
- @api annotation marks public contract for project extensions
- Default values prevent runtime errors from missing configuration
- Centralized constants avoid duplication and inconsistencies
- Enables environment-specific overrides without code changes

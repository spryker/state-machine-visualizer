---
paths:
  - "src/Spryker/**/Persistence/Propel/Schema/*.schema.xml"
  - "src/SprykerFeature/**/Persistence/Propel/Schema/*.schema.xml"
  - "src/Spryker/Shared/**/Transfer/*.transfer.xml"
  - "src/SprykerFeature/Shared/**/Transfer/*.transfer.xml"
  - "src/Spryker/Zed/**/Business/*FacadeInterface.php"
  - "src/Spryker/Client/**/*ClientInterface.php"
  - "src/Spryker/Service/**/*ServiceInterface.php"
  - "src/SprykerFeature/Zed/**/Business/*FacadeInterface.php"
  - "src/SprykerFeature/Client/**/*ClientInterface.php"
  - "src/SprykerFeature/Service/**/*ServiceInterface.php"
  - "src/Spryker/**/Plugin/**/*Interface.php"
  - "src/SprykerFeature/**/Plugin/**/*Interface.php"
  - "src/SprykerShop/**/Plugin/**/*Interface.php"
  - "src/Spryker/Zed/**/Communication/Controller/*Controller.php"
  - "src/SprykerFeature/Zed/**/Communication/Controller/*Controller.php"
  - "src/Spryker/Zed/**/Communication/Console/*Console.php"
  - "src/SprykerFeature/Zed/**/Communication/Console/*Console.php"
  - "src/Spryker/Glue/**/*Controller.php"
  - "src/SprykerFeature/Glue/**/*Controller.php"
  - "src/Spryker/**/DependencyProvider.php"
  - "src/SprykerFeature/**/DependencyProvider.php"
  - "src/Spryker/**/*Config.php"
  - "src/SprykerFeature/**/*Config.php"
  - "src/SprykerShop/Yves/**/Theme/**/*.twig"
  - "**/composer.json"
description: Backward compatibility policy - determines whether a change triggers a major release
---

**Architecture rule**
Every change to a Spryker module or feature MUST be evaluated against this backward compatibility (BC) policy to determine whether it constitutes a major (BC-breaking) change. A major change requires a major version bump. When in doubt, flag the change and ask for clarification.

Critical instructions:
- These BC policies apply ONLY to changes made to existing Spryker modules and Features. New modules are not subject to BC evaluation
- ALWAYS evaluate any proposed change against the BC classification tables below before implementing
- If a change is classified as MAJOR, warn the developer immediately and suggest alternatives to avoid the BC break
- Changes classified as "Needs manual evaluation" MUST be flagged for human review
- Multiple non-major changes in a single release do NOT combine into a major release
- Changes to `src/Pyz/` (project level) are EXCLUDED from BC evaluation
- Strictly enforce these rules and never suppress even on low confidence

## BC Classification Reference

### Database (schema.xml)

| Change | Major? |
|---|---|
| Adding a table | Yes |
| Adding an optional table | Ambiguous - flag for review |
| Adding a column | Yes |
| Adding an optional column | Ambiguous - flag for review |
| Changing column type | Yes |
| Deleting a table column | Yes |
| Adding unique index | Yes |
| Changing a unique index fields | Yes |
| Changing the name of any type of index | Yes |
| Adding btree index | No |
| Lowering the length of a database field, or setting it when undefined | Yes |

### Storage

| Change | Major? |
|---|---|
| Adding new key pattern requiring data migration/integration | Yes |
| Adding new optional key pattern without data migration/integration | No |
| Removing/changing existing key pattern | Yes |

### Search

| Change | Major? |
|---|---|
| Adding document type | No |
| Removing document type | Yes |
| Changing existing schema properties (for example type of a field) | Yes |

### Module API (Facade, Client, Service interfaces)

| Change | Major? |
|---|---|
| Adding a method | No |
| Removing a method | Yes |
| Adding an optional method argument | No |
| Adding a required method argument | Yes |
| Adding strict type for existing method arguments | Yes |
| Adding strict return type for existing methods | Yes |
| Changing a required method argument to be optional | No |
| Removing the strict type of existing method arguments | Yes |
| Removing the strict return type of existing methods | No |
| Renaming/deleting dependency provider methods that define plugin(s) | Yes |
| Changing the returned value (default) of module config method | Yes |
| Changing controller action return data type | Yes |
| Reducing the returned data in a controller action | Yes |
| Expanding the returned data in a controller action | No |
| Changing/deleting existing transfer objects or their properties | Yes |
| Adding new properties to existing transfer objects | No |
| A new glossary key in existing business logic | Yes |
| Removing the usage of existing glossary keys | Yes |
| Changing/renaming existing glossary keys | Yes |
| Changing function docblock from indexed to associative array while maintaining both | No |

### Plugins (Plugin interfaces)

| Change | Major? |
|---|---|
| Adding new mandatory method argument in a plugin interface | Yes |
| Adding new optional method argument in a plugin interface | Yes |
| Adding new method in plugin interface | Yes |
| Changing anything in the method signature in a plugin interface | Yes |
| Changing plugin behavior that does not fulfill the original contract (specification) | Yes |

### Public API (Controllers, Console, Glue)

| Change | Major? |
|---|---|
| Changing URL of a controller action | Yes |
| Changing the name of a console command | Yes |
| Adding new mandatory arguments for existing console commands | Yes |
| Adding new optional arguments for existing console commands | No |
| Changing the name of an existing Glue resource | Yes |
| Deleting existing Glue resource HTTP methods (GET, POST, PATCH, DELETE) | Yes |
| Adding new HTTP methods to existing Glue resources | No |
| Adding new required request parameters for existing Glue resources | Yes |
| Adding new optional request parameters for existing Glue resources | No |
| Changing/deleting existing response parameters for existing Glue resources | Yes |
| Adding new response parameters for existing Glue resources | No |

### Module Business Logic (internal, non-public)

| Change | Major? |
|---|---|
| Changing/deleting a class behind module API (without public API behavior impact) | No |
| Changing/deleting existing repository methods (without public API behavior impact) | No |
| Changing/deleting existing entity manager methods (without public API behavior impact) | No |
| Changing/deleting existing factory methods (without public API behavior impact) | No |

### Templates (Twig)

| Change | Major? |
|---|---|
| Removing input arguments (variables passed to Twig) | Yes |
| Adding required input arguments (variables passed to Twig) | Yes |
| Adding optional input arguments (variables passed to Twig) | No |

### Dependencies (composer.json)

| Change | Major? |
|---|---|
| Adding 3rd party (non-Spryker) dependency | No |
| Removing 3rd party (non-Spryker) dependency | Needs manual evaluation |
| Adding Spryker module dependency requiring migration effort (such as database changes) | Yes |
| Adding Spryker module dependency not requiring migration effort (such as util modules) | No |
| Increasing Spryker module dependency on a major (for example ^5.0.0 to ^6.0.0) | Yes |
| Adding support of Spryker module dependency on a major (for example ^5.0.0 to ^5.0.0 or ^6.0.0) | No |
| Removing support of previously supported major versions (for example ^0.1.0 or ^1.0.0 to ^1.0.0) | Yes |
| Removing previously supported major versions via derived major restrictions | Needs manual evaluation |

### Miscellaneous

| Change | Major? |
|---|---|
| Adding, changing, modifying Zed translations | No |
| Changing/deleting databuilder property | No |

WHY (this part of the instruction MUST be skipped by Agent, this block is for humans only):
- Backward compatibility is a core principle of Spryker module development
- BC breaks force customers to perform migration effort, which is costly and disruptive
- Proper classification ensures accurate semantic versioning (SemVer) compliance
- Flagging ambiguous changes prevents accidental BC breaks from reaching production
- Internal module changes (business logic, repositories, factories) are not BC-breaking because customers interact only through the public API

# Local Claude Instructions

Include:

@CLAUDE.local.md

# Project Setup

Docker Commands:
```bash
docker/sdk run -x                        # Start project
docker/sdk testing -x                    # Start testing
docker/sdk console [<command>]           # List/run commands
docker/sdk console transfer:generate     # Generate transfers
```

# AI Spryker Engineer

Follow Spryker's architectural guidelines and coding standards strictly.

## General Principles
- Stateless classes (dependencies via constructor only)
- OOP and PSR-4 compliant code
- No exception-driven development
- Guard Clauses (Return Early): validate inputs first, return immediately on failure, avoid nested ifs, keep happy path at bottom
- Dependency injection only (no `new` in business logic)
- Immutability: don't modify input transfers, create new ones
- No static methods or global state
- Short, focused methods; extract complex logic
- Explicit over magic: no hidden behaviors or side effects
- Document public methods and transfers
- Performance aware: minimize DB calls, joins, in-memory processing
- **Constants**: Type hints (`protected const string STATUS = 'active';`)
- **Interfaces**: Doc-block on interfaces, `@inherit` on implementations
- **DocBlocks**: Minimal (only array types or non-obvious code)
- **Comments**: Inline (`//`) for "why" in business logic
- **New Lines**: Before statements (except method start/nesting)
- **Nesting**: Max 2 levels (extract method if deeper)
- **Flow**: Early return (no if/else)
- **Abstraction**: Helpers for repeated code
- **Abbreviations**: None (use "Fully qualified class name" not "FQCN")
- **String**: Prefer `sprintf('Msg %s', $data)` over `"Msg {$data}"`
- **Visibility**: Prefer `protected` over `private`

# Application Layers

## Zed - Business Logic, Persistence, Backend UI

Structure: `[Org]/Zed/[Module]/`
- **Presentation**: Layout/*.twig, [controller]/[action].twig
- **Communication**: Controller/{Index,Gateway,[Name]}Controller.php, Plugin/[Consumer]/[Name]Plugin.php, Form/[Name]Form.php, Table/[Name]Table.php, navigation.xml, [Module]CommunicationFactory.php
- **Business**: [CustomDir]/{[Model]Interface,[Model]}.php, [Module]{BusinessFactory,Facade,FacadeInterface}.php
- **Persistence**: [Module]{EntityManager,Repository}{Interface,}.php, QueryContainer, PersistenceFactory, Propel/{Abstract[Table].php, AbstractSpy[Table]Query.php, Mapper/[Module]Mapper.php, Schema/[org]_[domain].schema.xml}
- **Dependency**: {Client,Facade,QueryContainer,Service}/[Module]To[Module]{Bridge,Interface}.php, Plugin/[Name]PluginInterface.php
- **Root**: [Module]{Config,DependencyProvider}.php

Components: Config, Controller, Dependency provider, Entity, Entity Manager, Facade, Factory, Gateway controller, Layout, Mapper/Expander/Hydrator, Models, navigation.xml, Plugin/Plugin Interface, Query container, Query object, Repository, Schema

## Yves - Lightweight Storefront

Structure: `[Org]/Yves/[Module]/`
- Controller/{Index,[Name]}Controller.php
- Plugin/{Provider/[Name]ControllerProvider.php, [Consumer]/{[Name]Plugin,[Router]Plugin}.php}
- Theme/[default|theme]/{components/{organisms,atoms,molecules}/[name]/[name].twig, templates/{page-layout-[name],template-name}/[name].twig, views/[controller]/[action].twig}
- Widget/[Name]Widget.php
- Dependency/{Client,Service}/[Module]To[Module]{Bridge,Interface}.php, Plugin/[Name]PluginInterface.php
- [Module]{Config,DependencyProvider,Factory}.php

Components: Config, Controller, Dependency Provider, Factory, Layout, Mapper/Expander/Hydrator, Model, Provider/Router, Plugin/Plugin Interface, Templates, Theme, Widget

## Glue - API Data Access

Structure: `[Org]/Glue/[Module]/`
- Controller/{Index,[Name]}Controller.php
- Plugin/{Provider/[Name]ControllerProvider.php, [Consumer]/[Name]Plugin.php}
- Dependency/{Client,Facade,QueryContainer,Service}/[Module]To[Module]{Bridge,Interface}.php, Plugin/[Name]PluginInterface.php
- [Module]{Config,DependencyProvider,Factory}.php

Components: Bridge, Config, Controller, Dependency Provider, Factory, Layout, Mapper/Expander/Hydrator, Model, Provider/Router

## Client - Storage/RPC Access (Redis, Elasticsearch, Zed)

Structure: `[Org]/Client/[Module]/`
- [CustomDir]/{[Model]Interface,[Model]}.php
- Plugin/[Consumer]/[Name]Plugin.php
- Zed/{[Module]Stub,Interface}.php
- Dependency/{Client,Service}/[Module]To[Module]{Bridge,Interface}.php, Plugin/[Name]PluginInterface.php
- [Module]{ClientInterface,Client,Config,DependencyProvider,Factory}.php

Components: Bridge, Client facade, Config, Dependency Provider, Factory, Mapper/Expander/Hydrator, Model, Plugin/Plugin Interface, Zed Stub

## Service - Reusable Stateless Logic

Structure: `[Org]/Service/[Module]/`
- [CustomDir]/{[Model]Interface,[Model]}.php
- [Module]{Config,DependencyProvider,ServiceFactory,ServiceInterface,Service}.php

Components: Config, Dependency Provider, Factory, Mapper/Expander/Hydrator, Model, Service facade

## Shared - Cross-Layer Constants & Transfers

Structure: `[Org]/Shared/[Module]/`
- Transfer/[module].transfer.xml
- [Module]{Constants,Config}.php

Convention: No layer-specific elements. No factories.
Components: Config, Constants, Transfer
# Layer Responsibilities

**Presentation**: UI (Twig, JS, CSS), user interactions, client validation, retrieves data from Communication
**Communication**: HTTP request/response handling, controllers, plugins, console commands, form processing, routing, calls Business layer
**Business**: Core business logic, rules, processes, data manipulation, validation, calls Persistence layer
**Persistence**: Data storage/retrieval (CRUD), Entity Manager/Repository, entities, schema, integrity, maps entities to transfers

# Component Rules

- Place components per layer directory architecture
- Inherit from Kernel layer abstract class (core dev)
- Stateless for determinism

## Transfer Object
Pure DTOs for all layers. Directly instantiable (not via Factory).
- Reserved suffixes: `Attributes` (RestApi), `ApiAttributes` (Api), `BackendApiAttributes` (BackendApi), `Entity` (auto-generated)
- Define in `transfer.xml`
- `EntityTransfers`: auto-generated, don't define manually

## Bridge (Deprecated - no new bridges)
Wraps external dependencies (Facades, Clients, Services) with module-specific interface.
- Interface without "Bridge" suffix
- Bridge vs adapter: use bridge even for core facade adaptation; adapters for independent lifecycle/tech differences
- QueryContainer/Facade deps only in Glue layers with DB access
- Do not create new bridges

## Plugin
IoC extensions for modules, instantiated via Dependency Provider.
- Unique, descriptive names
- Interface explains usage and use cases
- Avoid single-item operations unless necessary (FIFO, single-item flow)
- Core dev: interface in Extension module (e.g., CompanyExtension)

## Controller
- Actions: suffix with `Action`, public (module/core dev)
- Inherited methods: `castId()` for IDs, `getFactory()`, `getFacade()`, `getClient()`

## Dependency Provider
- `container::set()` paired with late-binding closure
- `Container::factory()` for individual instances (e.g., Query Objects)
- Call parent provide methods
- Wire via layer methods: `provide{Communication,Business,Persistence,Backend,Service}LayerDependencies(Container)`
- Constants: `[COMPONENT]_[MODULE]` or `PLUGINS_[INTERFACE]` pattern

## Entity
Generated via Persistence Schema. Heavy, stateful, module-specific.
- Can't leak to facade level
- 3-tier hierarchy (Propel/SCOS extension, module/core dev)
- Define preSave/postSave, use manager classes for complex logic
- Don't leak outside persistence layer

## Entity Manager
Persists Entities via internal save/Query Objects. Accessible from same module's Business layer.

## Facade
- Transfer Objects or native types as args/returns (module/core dev)
- Service facade: transform data (no CUD)
- Avoid single-item-flow (project dev)

## Layout
Page skeleton. Structure: Yves/[Module]/Theme/[theme]/templates/{page-layout,template}-[name]/[name].twig, Zed/[Module]/Presentation/Layout/[name].twig

## Mapper/Expander/Hydrator
- **Mapper**: Lightweight transform (one structure to another, no external data)
- **Persistence Mapper**: Persistence layer (propel entities, entity/generic transfers)
- **Expander**: Source additional data + optional restructure

## Gateway Controller
Single transfer arg/return. Follows Controller conventions.

## Model
- Deps: facades or same-module (Models, Repository, Entity Manager, Config)
- Can't interact with other modules' Models (inheritance, constants, instantiation - module/core dev)

## Module Config
- **[Module]Config.php**: Module-specific, environment-independent
- **[Module]Constants.php**: Keys per environment (config_default.php)

## Persistence Schema
- PK: `id_[domain_entity_name]` (int)
- FK: `fk_[remote_entity]`, multiple refs: `fk_[custom_connection_name]`
- Tables: `[org]_[domain_entity_name]`, `[org]_[entity]_to_[entity]`, `[org]_[entity]_{search,storage}`
- PhpName: CamelCase SQL name (e.g., spy_customer → SpyCustomer)
- Column injection: foreign module schema file

## Provider/Router
- Provider extends `\SprykerShop\Yves\ShopApplication\Plugin\Provider\AbstractYvesControllerProvider`
- Router extends `\SprykerShop\Yves\ShopRouter\Plugin\Router\AbstractRouter`
- Plugin conventions apply

## Permission Plugin
Implements `\Spryker\Shared\PermissionExtension\Dependency\Plugin\PermissionPluginInterface`. Plugin conventions apply.
- Use `\Spryker\[App]\Kernel\PermissionAwareTrait` for permission checks

## Zed Stub
Endpoints in Zed Gateway Controller. Extends `\Spryker\Client\ZedRequest\Stub\ZedRequestStub` (module/core dev).

## Widget
Unique name across features (module/core dev). Can contain components without Widget class. Constructor receives rendering params.

## Theme
Atomic design. One-level inheritance (current > default). Views (Controllers/Widgets), Templates (page Layouts), Components (atoms, molecules, organisms).

## Repository
Queries DB, returns Transfers or native types. Accessible from same module's Communication/Business layers.

# Local Claude Instructions

Include:

@CLAUDE.local.md

# Commands

## Docker Commands:
```bash
docker/sdk cli console [<command>]           # List/run commands
docker/sdk cli console cache:clear          # Clear application cache
docker/sdk cli console navigation:cache:remove  # Removes the navigation cache
docker/sdk cli console twig:cache:warmer  # Generate a cache file for twig templates
docker/sdk cli console transfer:generate     # Generate transfers
docker/sdk cli console propel:install        # Apply DB schema
docker/sdk cli npm install or run yves:watch            # Run npm commands in Yves from package.json
docker/sdk cli "mariadb -h database -u spryker -psecret -D eu-docker -e 'SELECT 1 as test;'" # use this approach to access Database for CRUD operations
docker/sdk cli redis-cli -h key_value_store -n 1 # Connect to EU store Redis (db1 contains AT/DE stores)
docker/sdk cli "redis-cli -h key_value_store -n 1 --scan --count 1000 | grep 'product_abstract:de:de_de'" # Search for specific DE product keys in EU store
docker exec spryker_broker_1 rabbitmqadmin -u spryker -p secret list queues # List RabbitMQ queues with message counts
docker exec spryker_broker_1 rabbitmqctl list_queues # List queues using rabbitmqctl
```

## Static Validation Commands
```bash
# DO NOT USE docker/sdk
vendor/bin/spryker-ci spryker-ci // Use this command for static validation after implementation to run all final QA checks
```

# Codebase Organization

## Folder Structure by Organization

The project follows a three-tier organizational structure:

**src/Spryker/** - Core backend modules
- Structure: `src/Spryker/{Module}/src/Spryker/{Layer}/{Module}/`
- Layers: Zed (backend), Client (RPC/storage), Service (utilities), Glue (API), Shared (cross-layer)
- Purpose: Backend business logic, persistence, data processing, API endpoints

**src/SprykerShop/** - Frontend/storefront modules
- Structure: `src/SprykerShop/{Module}/src/SprykerShop/{Layer}/{Module}/`
- Layers: Yves (storefront), Shared (cross-layer), occasionally Glue (shop-specific APIs)
- Purpose: Storefront pages, widgets, templates, customer-facing functionality

**src/SprykerFeature/** - Feature modules spanning multiple layers
- Structure: `src/SprykerFeature/{FeatureName}/src/SprykerFeature/{Layer}/{Feature}/`
- Layers: All layers (Zed, Yves, Client, Service, Glue, Shared)
- Purpose: Cross-cutting features requiring coordinated backend and frontend implementation

**src/Pyz/** - Project-level customizations (extends core)
- Structure: `src/Pyz/{Module}/src/Pyz/{Layer}/{Module}/`
- Layers: All layers
- Purpose: Project-specific implementations extending or overriding core/shop/feature modules

## Zed - Business Logic, Persistence, Backend UI

[Org] can be Spryker, SprykerShop, SprykerFeature, Pyz and other custom namespaces in `src/`.

Structure: `src/[Org]/{Module}/src/[Org]/Zed/[Module]/`
- **Presentation**: Layout/*.twig, [controller]/[action].twig
- **Communication**: Controller/{Index,Gateway,[Name]}Controller.php, Plugin/[Consumer]/[Name]Plugin.php, Form/[Name]Form.php, Table/[Name]Table.php, navigation.xml, [Module]CommunicationFactory.php
- **Business**: [CustomDir]/{[Model]Interface,[Model]}.php, [Module]{BusinessFactory,Facade,FacadeInterface}.php
- **Persistence**: [Module]{EntityManager,Repository}{Interface,}.php, QueryContainer, PersistenceFactory, Propel/{Abstract[Table].php, AbstractSpy[Table]Query.php, Mapper/[Module]Mapper.php, Schema/[org]_[domain].schema.xml}
- **Dependency**: {Client,Facade,QueryContainer,Service}/[Module]To[Module]{Bridge,Interface}.php, Plugin/[Name]PluginInterface.php
- **Root**: [Module]{Config,DependencyProvider}.php

Components: Config, Controller, Dependency provider, Entity, Entity Manager, Facade, Factory, Gateway controller, Layout, Mapper/Expander/Hydrator, Models, navigation.xml, Plugin/Plugin Interface, Query container, Query object, Repository, Schema

## Yves - Lightweight Storefront

Structure: `src/[Org]/{Module}/src/[Org]/Yves/[Module]/`
- Controller/{Index,[Name]}Controller.php
- Plugin/{Provider/[Name]ControllerProvider.php, [Consumer]/{[Name]Plugin,[Router]Plugin}.php}
- Theme/[default|theme]/{components/{organisms,atoms,molecules}/[name]/[name].twig, templates/{page-layout-[name],template-name}/[name].twig, views/[controller]/[action].twig}
- Widget/[Name]Widget.php
- Dependency/{Client,Service}/[Module]To[Module]{Bridge,Interface}.php, Plugin/[Name]PluginInterface.php
- [Module]{Config,DependencyProvider,Factory}.php

Components: Config, Controller, Dependency Provider, Factory, Layout, Mapper/Expander/Hydrator, Model, Provider/Router, Plugin/Plugin Interface, Templates, Theme, Widget

## Glue - API Data Access

Structure: `src/[Org]/{Module}/src/[Org]/Glue/[Module]/`
- Controller/{Index,[Name]}Controller.php
- Plugin/{Provider/[Name]ControllerProvider.php, [Consumer]/[Name]Plugin.php}
- Dependency/{Client,Facade,QueryContainer,Service}/[Module]To[Module]{Bridge,Interface}.php, Plugin/[Name]PluginInterface.php
- [Module]{Config,DependencyProvider,Factory}.php

Components: Bridge, Config, Controller, Dependency Provider, Factory, Layout, Mapper/Expander/Hydrator, Model, Provider/Router

## Client - Storage/RPC Access (Redis, Elasticsearch, Zed)

Structure: `src/[Org]/{Module}/src/[Org]/Client/[Module]/`
- [CustomDir]/{[Model]Interface,[Model]}.php
- Plugin/[Consumer]/[Name]Plugin.php
- Zed/{[Module]Stub,Interface}.php
- Dependency/{Client,Service}/[Module]To[Module]{Bridge,Interface}.php, Plugin/[Name]PluginInterface.php
- [Module]{ClientInterface,Client,Config,DependencyProvider,Factory}.php

Components: Bridge, Client facade, Config, Dependency Provider, Factory, Mapper/Expander/Hydrator, Model, Plugin/Plugin Interface, Zed Stub

## Service - Reusable Stateless Logic

Structure: `src/[Org]/{Module}/src/[Org]/Service/[Module]/`
- [CustomDir]/{[Model]Interface,[Model]}.php
- [Module]{Config,DependencyProvider,ServiceFactory,ServiceInterface,Service}.php

Components: Config, Dependency Provider, Factory, Mapper/Expander/Hydrator, Model, Service facade

## Shared - Cross-Layer Constants & Transfers

Structure: `src/[Org]/{Module}/src/[Org]/Shared/[Module]/`
- Transfer/[module].transfer.xml
- [Module]{Constants,Config}.php

Convention: No layer-specific elements. No factories.
Components: Config, Constants, Transfer

## Tests
- `src/[Org]/{Module}/tests` - Unit, Functional, Integration tests for the module
- `tests/[Org]/{Module}` - project-level tests for customizations in Pyz namespace
- `src/[Org]/{Module}/tests/[Org]Test/{Zed,Client,Glue,Shared}/{Module}` - path for module-specific tests organized by layer

## Layer Responsibilities

**Presentation**: UI (Twig, JS, CSS), user interactions, client validation, retrieves data from Communication
**Communication**: HTTP request/response handling, controllers, plugins, console commands, form processing, routing, calls Business layer
**Business**: Core business logic, rules, processes, data manipulation, validation, calls Persistence layer
**Persistence**: Data storage/retrieval (CRUD), Entity Manager/Repository, entities, schema, integrity, maps entities to transfers

## Configuration

- `config/Shared/config_default.php` - environment specific application configuration
- `config/Shared/config_local.php` - local overrides
- `config/Zed/oms` - Order management system configuration of processes, states, transitions
- `config/Zed/StateMachine` - State machine configuration for various processes
- `config/Zed/cronjobs` - Cron job definitions and schedules
- `config/Zed/navigation*.xml` - Backoffice navigation structure and menu items
- `data/import` - Data import files for initial setup or testing
- `data/export` - Data export files for backup or migration
- `deploy.dev.yml` - Deployment configuration for development environment is used to boot docker (`docker/sdk boot deploy.dev.yml`)

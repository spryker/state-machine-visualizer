---
paths: "**"
description: Reference documentation for Spryker module structure, layers, and organization
---
# Spryker Architecture Reference

## Module Structure

Spryker modules are organized in the following structure:
- **Core modules**: `src/Spryker/`
- **Shop modules**: `src/SprykerShop/`
- **Feature modules**: `src/SprykerFeature/`
- **Project modules**: `src/Pyz/` (WARNING: IGNORE - No changelogs needed)

## Layer Organization

### Backend Layers (Zed)
Located in `src/Spryker/Zed/{ModuleName}/`

- **`Business/`** - Business logic layer (Internal API)
  - Contains business models, facades, and business logic
  - Customers can extend classes here
  - Changes = MINOR release

- **`Communication/`** - Communication layer (Internal API)
  - Controllers, forms, tables
  - Customers can extend classes here
  - Changes = MINOR release

- **`Persistence/`** - Persistence layer (Internal API)
  - Repository, entity manager, query containers
  - Customers can extend classes here
  - Changes = MINOR release

### Frontend Layer (Yves)
Located in `src/SprykerShop/Yves/{ModuleName}/`

- **`Theme/`** - Frontend assets and components
  - Twig templates, TypeScript, SCSS
  - Atomic design components (atoms, molecules, organisms)

- **`Plugin/`** - Frontend plugins (Internal API)

### Public API Layers

- **`Client/`** - Client layer (Public API)
  - Located in `src/Spryker/Client/{ModuleName}/`
  - Used to communicate between Yves and Zed
  - Changes to interfaces = MAJOR release

- **`Service/`** - Service layer (Public API)
  - Located in `src/Spryker/Service/{ModuleName}/`
  - Stateless services used across layers
  - Changes to interfaces = MAJOR release

- **`Shared/`** - Shared code between layers
  - Located in `src/Spryker/Shared/{ModuleName}/`
  - Constants, transfer objects, configuration

## Frontend Structure (Atomic Design)

Located in `src/SprykerShop/Yves/{ModuleName}/Theme/{ThemeName}/components/`

- **`atoms/`** - Basic building blocks (buttons, inputs, labels)
- **`molecules/`** - Groups of atoms (forms, navigation, cards)
- **`organisms/`** - Groups of molecules (headers, product lists, footers)
- **`templates/`** - Page layout structures
- **`pages/`** - Specific page instances

## Public vs Internal API

### Public API (MAJOR when changed)
- **Facade interfaces** (`*FacadeInterface`)
- **Client interfaces** (`*ClientInterface`)
- **Service interfaces** (`*ServiceInterface`)
- **Plugin interfaces** (implemented by customers)
- **Transfer objects** (defined in `*.transfer.xml`)
- **Database schema** (defined in `*.schema.xml`)
- **HTTP/CLI endpoints** (controller routes, console commands)
- **Glue REST API** (resource endpoints)
- **Frontend components** (atoms, molecules, organisms)
- **Global SASS variables/mixins**

### Internal API (MINOR when changed)
- **Business layer classes** (models, factories)
- **Communication layer classes** (controllers, forms)
- **Persistence layer classes** (repositories, entity managers)
- **Internal constructors and method signatures**
- **Protected/private methods** (when they affect inheritance)

## File Path Patterns for Analysis

### Backend PHP Files
```
src/Spryker/Zed/{ModuleName}/Business/         → Internal API
src/Spryker/Zed/{ModuleName}/Communication/    → Internal API
src/Spryker/Zed/{ModuleName}/Persistence/      → Internal API
src/Spryker/Client/{ModuleName}/               → Public API
src/Spryker/Service/{ModuleName}/              → Public API
src/Spryker/Shared/{ModuleName}/               → Shared (varies)
```

### Frontend Files
```
src/SprykerShop/Yves/{ModuleName}/Theme/*/components/atoms/      → Public API
src/SprykerShop/Yves/{ModuleName}/Theme/*/components/molecules/  → Public API
src/SprykerShop/Yves/{ModuleName}/Theme/*/components/organisms/  → Public API
src/SprykerShop/Yves/{ModuleName}/Theme/*/styles/                → Public API (global styles)
```

### Schema Files
```
src/Spryker/*/Persistence/Propel/Schema/*.schema.xml    → Database schema (Public API)
src/Spryker/Shared/*/Transfer/*.transfer.xml            → Transfer objects (Public API)
```

### Configuration Files
```
*/composer.json      → Dependency changes
*/package.json       → Frontend dependency changes
*/tsconfig.json      → TypeScript configuration
```

## Important Notes

- **Always ignore `src/Pyz/` changes** - These are project-level customizations, not module changes
- **Feature modules** (`src/SprykerFeature/`) follow the same rules as core modules
- **Shop modules** (`src/SprykerShop/`) are primarily frontend-focused
- **Core modules** (`src/Spryker/`) contain backend business logic

## Spryker Namespaces

**Core**:
- `Spryker\*`: Business logic (vendor/spryker/spryker/Bundles/[Module]/)
- `SprykerShop\*`: Storefront (vendor/spryker-shop/[module]/)
- `SprykerFeature\*`: Feature integration (vendor/spryker-feature/[feature]/)
- `SprykerEco\*`: Third-party integrations (vendor/spryker-eco/[module]/)
- `SprykerSdk\*`: Dev tools (vendor/spryker-sdk/[module]/)
- `[Module]Extension`: Plugin interfaces (vendor/spryker/spryker/Bundles/[Module]Extension/)

**Project**:
- `Pyz\*`: Project customizations (src/Pyz/[App]/[Module]/)

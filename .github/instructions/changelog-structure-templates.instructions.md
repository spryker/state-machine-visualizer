---
applyTo: '**'
description: 'Changelog structure, sections, and templates for Spryker modules'
---
# Changelog Structure and Templates

## Output Format

```markdown
#### Module ModuleName

##### Change log

[Sections here]
```

## Section Order

Include only sections with content:

1. **Initial Release** - New modules only
2. **Breaking Changes** - MAJOR releases only, always first
3. **Fixes** - Bug fixes
4. **Improvements** - New features
5. **Deprecations** - Deprecated functionality
6. **Adjustments** - Composer updates, minor tweaks
7. **BC breaking impact** - Hidden BC breaks (rare, e.g., security fixes)

## Templates

### New Module
```markdown
Initial Release

- Introduced wishlist sharing feature to enable customers to share product selections with friends and family.
```

### API Changes
```markdown
Breaking Changes

- Removed legacy cart calculation method - migrate to new calculation engine for improved accuracy and performance.
- Changed order processing signature to support multi-currency transactions.

Improvements

- Introduced bulk discount calculation to help customers see savings on volume purchases immediately.

Deprecations

- Deprecated `FacadeInterface::oldMethod()` - use new calculation API instead.
```

### Database Changes
```markdown
Improvements

- Added customer preference tracking to enable personalized product recommendations.
- Introduced order history indexing to improve search performance and reduce page load times.

Breaking Changes

- Removed obsolete pricing field - existing data will be migrated automatically during deployment.
```

### Transfer Changes
```markdown
Improvements

- Introduced shipping estimation data structure to provide customers with accurate delivery time predictions.
- Added discount breakdown fields to show customers exactly how much they save on each item.

Breaking Changes

- Removed legacy payment structure - update payment integrations to use new secure payment transfers.
```

### Dependency Changes
```markdown
Improvements

- Added payment gateway module to support additional payment methods for better customer convenience.

Adjustments

- Updated search module constraints to enable faster product discovery.

Breaking Changes

- Increased storage module version requirement to support improved caching and faster page loads.
```

### Frontend Changes
```markdown
Improvements

- Introduced quick-add-to-cart button to reduce checkout friction and improve conversion rates.
- Added real-time stock indicators to help customers make informed purchase decisions.

Breaking Changes

- Removed legacy checkout component - update templates to use new streamlined checkout flow.
```

### Bug Fixes
```markdown
Fixes

- Fixed cart total calculation to correctly apply promotional discounts, ensuring customers see accurate final prices.
```

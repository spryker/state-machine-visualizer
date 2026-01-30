---
name: feature-documentation
description: Use when documenting Spryker features (new, updates, or integration guides), creating feature docs in resources/docs/Features/, or when feature documentation structure is unclear
---

# Spryker Feature Documentation

## Overview

**Single-file, AI-optimized documentation for Spryker features.** Prioritizes practical usage over comprehensive theory.

**Core principle:** Minimize tokens while maximizing utility. Developers and AI need "how to use" and "how to integrate" - architecture details come last.

## When to Use

- Creating new feature documentation
- Updating existing feature docs after changes
- Documenting feature integration requirements
- Establishing consistent feature doc structure

**When NOT to use:**
- Project-specific customizations (use CLAUDE.md)
- Module API reference (link to code)
- General Spryker concepts (link to official docs)

## File Structure

```
resources/docs/Features/
  [FeatureName]/
    README.md              # Single file containing everything
```

**ONE file per feature. Not multiple files.**

## README.md Mandatory Structure

```markdown
# [Feature Name]

## What It Does
[1-2 sentences: business capability this feature provides]

## Quick Start
[Minimal code example showing basic usage - 5-10 lines]

## Integration Requirements

### Required Modules
- Module names with one-line purpose

### Required Configuration
```php
// Actual config code
```

### Required Plugins
```php
// Actual plugin registration code
```

## Usage Examples

### [Common Use Case 1]
```php
// Complete, runnable code example
```

### [Common Use Case 2]
```php
// Complete, runnable code example
```

## Key Facades & Methods

| Facade | Method | Purpose |
|--------|--------|---------|
| CustomerFacade | createCustomer() | Creates new customer |

## Transfer Objects

### CustomerTransfer
```xml
<!-- Actual transfer schema snippet -->
```

**Key fields:**
- `idCustomer` (int): Primary identifier
- `email` (string): Unique email address

## Extension Points

### [PluginInterface Name]
**When to implement:** [Specific trigger condition]
```php
// Interface definition or usage example
```

## Architecture Overview

**Module layers:**
- Client: [One-line responsibility]
- Zed: [One-line responsibility]
- Persistence: [One-line responsibility]

**Key dependencies:**
- [Module]: [Why needed]

## Common Issues

| Symptom | Cause | Solution |
|---------|-------|----------|
| [Specific error/behavior] | [Root cause] | [Fix code or config] |

## Testing

**Entry points to test:**
- `CustomerFacade::createCustomer()`
- `CustomerController::registerAction()`

**Test approach:** Codeception with given/when/then syntax. Test outcomes, not flows.

```php
// Example test method name
public function testGivenValidDataWhenCreatingCustomerThenCustomerIsPersistedWithCorrectEmail(): void
```
```

## Section Priority & Token Optimization

**Must have (always include):**
1. What It Does
2. Quick Start
3. Integration Requirements
4. Usage Examples
5. Key Facades & Methods

**Include if relevant:**
6. Transfer Objects (only key fields)
7. Extension Points (only common ones)
8. Common Issues (grow organically)

**Optional (link to code instead):**
9. Architecture Overview (only if non-obvious)
10. Testing (only if testing approach is unique)

## Code Examples Rules

- **Complete and runnable**: No `// ... rest of code` placeholders
- **Real-world**: Use actual feature code, not generic templates
- **Commented**: Explain WHY, not WHAT (code shows what)
- **Minimal**: 5-15 lines per example
- **Transfer schema snippets**: Show actual XML, not prose description

## Writing Style

**Be concise:**
- ❌ "This facade method is responsible for creating a new customer entity in the database with all associated data"
- ✅ "Creates new customer"

**Show, don't tell:**
- ❌ "Configure the module by setting the session timeout value"
- ✅ `protected const SESSION_TIMEOUT = 3600;`

**Tables over prose:**
- Use tables for facades, transfers, config options
- One line descriptions maximum

**Code over explanation:**
- Show plugin registration code, don't explain plugin system
- Show transfer XML, don't describe transfer fields in prose

## Red Flags - STOP

- Creating multiple separate files (architecture.md, integration.md, etc.)
- Writing comprehensive documentation "just in case"
- Explaining Spryker concepts (link to official docs)
- Time estimates for documentation completion (45 minutes, 2 hours, etc.)
- Verbose explanations before code examples
- Abstract descriptions without concrete examples
- "This section covers..." introductions
- Meta-sections like "Next Steps", "Reasoning for This Structure", "Validation Steps"
- Long explanations of WHY you structured the doc a certain way

**All of these mean: Refocus on minimal, practical, code-first documentation.**

## Common Rationalizations

| Excuse | Reality |
|--------|---------|
| "Comprehensive is better than incomplete" | Comprehensive wastes tokens. Minimal + code examples is sufficient. |
| "Different audiences need different docs" | One well-structured doc serves all audiences with scanning. |
| "Separation of concerns requires separate files" | Sections provide separation. Multiple files create navigation overhead. |
| "Architecture should come first" | Usage should come first. Architecture is context, not primary need. |
| "More examples are better" | 2-3 excellent examples beat 10 mediocre ones. Quality over quantity. |
| "This needs detailed explanation" | Code examples explain better than prose. Show, don't tell. |
| "Time estimates help set expectations" | Time estimates are always wrong. Focus on structure, not timeline. |
| "I should explain my reasoning" | The structure speaks for itself. Don't add meta-commentary. |
| "Next steps help the team" | Keep meta-content out of feature docs. Discuss workflow separately. |

## Update Workflow

**When updating feature docs after code changes:**

1. **Identify impact**: Which sections affected?
2. **Update code examples**: Ensure examples still work
3. **Update tables**: Facade methods, transfer fields
4. **Verify integration**: Plugin changes? Config changes?
5. **Update Common Issues**: New problems discovered?

**Don't rewrite entire doc.** Update only affected sections.

## Real-World Impact

**Token efficiency:** Single-file structure reduces AI context load by 70-80% vs multi-file documentation.

**Maintenance:** One file easier to keep in sync with code than 8 separate documents.

**Developer velocity:** Code examples provide immediate starting point vs reading architecture theory first.

# Skill Specification: review-integration

**Status:** 📋 Specification Only - Not Yet Implemented

This skill doesn't exist yet. This document serves as the specification for future implementation.

## Purpose

Validate implementation against PRD, TRD (if exists), and planning file to detect implementation drift. Ensures acceptance criteria are met and patterns are followed.

## Skill Metadata

```yaml
name: review-integration
description: Use when validating implementation against planning files, PRDs, and TRDs. Detects implementation drift by comparing code against requirements and acceptance criteria.
```

## Core Workflow

```mermaid
graph TD
    start((Load Review Context))
    load_docs[Load:<br/>• PRD<br/>• TRD if exists<br/>• Planning file<br/>• Documentation]

    extract_criteria[Extract:<br/>• Acceptance criteria PRD<br/>• Technical requirements TRD<br/>• File specifications Planning<br/>• Quality gates]

    validate_structure[Validate Structure:<br/>• All planned files exist?<br/>• All modifications made?<br/>• Tests created?]

    validate_acceptance[Validate Acceptance Criteria:<br/>• Each criterion testable?<br/>• Tests cover criteria?<br/>• Gherkin scenarios match?]

    validate_technical[Validate Technical Requirements:<br/>• Transfer objects correct? TRD<br/>• Facade methods match? TRD<br/>• Module dependencies correct? TRD]

    validate_patterns[Validate Patterns:<br/>• Documentation patterns followed?<br/>• Naming conventions correct?<br/>• Architecture layers correct?]

    run_quality_gates[Run Quality Gates:<br/>• All tests pass?<br/>• Static analysis clean?<br/>• Code style correct?]

    collect_drift[Collect All Drift:<br/>• Missing files<br/>• Pattern violations<br/>• Criteria not met<br/>• Technical deviations]

    drift_found{Drift Found?}

    generate_report[Generate Drift Report:<br/>• Severity Critical/High/Medium/Low<br/>• Affected files<br/>• Proposed fixes<br/>• References PRD section, TRD item]

    no_drift[Implementation Validated:<br/>✓ All criteria met<br/>✓ All patterns followed<br/>✓ Quality gates passed]

    done((Review Complete))

    start --> load_docs
    load_docs --> extract_criteria
    extract_criteria --> validate_structure
    validate_structure --> validate_acceptance
    validate_acceptance --> validate_technical
    validate_technical --> validate_patterns
    validate_patterns --> run_quality_gates
    run_quality_gates --> collect_drift
    collect_drift --> drift_found

    drift_found -->|yes| generate_report
    drift_found -->|no| no_drift

    generate_report --> done
    no_drift --> done
```

## Key Responsibilities

### 1. Context Loading

Load all necessary documents for review:

**Load PRD:**
- Read PRD file at specified path
- Extract all user stories
- Extract all acceptance criteria (Gherkin scenarios)
- Extract quality gates section
- Extract success metrics

**Load TRD (if exists):**
- Read TRD file if path provided
- Extract Transfer object specifications
- Extract Facade/Client method signatures
- Extract module dependencies
- Extract layer architecture requirements

**Load Planning File:**
- Read planning file
- Extract file specifications (files to create/modify)
- Extract test file specifications
- Extract quality gates
- Extract documentation references

**Load Documentation (if referenced):**
- Read documentation paths from planning file header
- Extract patterns and conventions
- Extract naming conventions
- Extract code examples

**Error handling:**
- PRD not found → Fatal error, cannot proceed
- Planning file not found → Fatal error, cannot proceed
- TRD not found (when specified) → Warning, skip TRD validation
- Documentation not found → Warning, skip pattern validation

### 2. Structural Validation

Verify all planned files exist and modifications made:

**Check files to create:**
- For each file in planning file's "Files to Create" sections
- Verify file exists at specified absolute path
- Flag if missing

**Check files to modify:**
- For each file in planning file's "Files to Modify" sections
- Verify file exists
- Verify file was actually modified (check git diff or timestamp)
- Flag if not modified

**Check test files:**
- For each test file specified in planning
- Verify test file exists
- Verify test file contains expected test methods
- Flag if missing

**Check for unexpected files:**
- Identify files created but not in planning file
- Flag as potential scope creep
- Severity: Low (may be legitimate support files)

### 3. Acceptance Criteria Validation

Validate each Gherkin scenario has corresponding test:

**For each user story in PRD:**

**Step 1: Extract Gherkin scenarios**
```
Scenario: Select currency from cart page
  Given I am on the cart page with items in USD
  When I select EUR from the currency dropdown
  Then all prices update to EUR within 500 milliseconds
  And the page does not reload
```

**Step 2: Find corresponding test**
- Search test files for method matching scenario
- Expected pattern: `testGiven[Context]When[Action]Then[Result]`
- Example: `testGivenCartPageInUsdWhenSelectEurThenPricesUpdateWithin500Ms`

**Step 3: Validate test content**
- Read test method
- Verify test actually tests the scenario (not just exists)
- Verify test follows Arrange/Act/Assert pattern
- Verify test uses proper assertions

**Step 4: Flag drift if:**
- No test found for scenario → Critical drift
- Test exists but doesn't test scenario → Critical drift
- Test method name doesn't match pattern → Medium drift
- Test doesn't follow Arrange/Act/Assert → Medium drift

### 4. Technical Requirements Validation (If TRD Exists)

Validate implementation against TRD specifications:

**Validate Transfer objects:**
- For each Transfer defined in TRD
- Check transfer XML file exists
- Verify properties match TRD (name, type, nullable)
- Flag mismatches

**Validate Facade/Client methods:**
- For each method signature in TRD
- Check method exists in Facade/Client
- Verify signature matches (params, return type)
- Flag mismatches

**Validate module dependencies:**
- For each dependency listed in TRD
- Check module is actually used in code
- Check no unlisted dependencies added
- Flag unexpected dependencies

**Validate layer architecture:**
- Verify business logic in Business/ layer (not Facade)
- Verify no direct DB access in Facade
- Verify layer responsibilities from TRD respected
- Flag layer violations

### 5. Pattern Validation

Validate implementation follows documented patterns:

**If documentation referenced:**

**Naming conventions:**
- Check class names match documented convention
- Check method names match documented convention
- Check variable names follow standards
- Flag violations

**Architecture patterns:**
- Check documented patterns applied
- Check code examples from docs followed
- Check integration patterns used correctly
- Flag deviations

**Coding standards (CLAUDE.md):**
- Constants use type hints
- Minimize doc-blocks
- Max nesting level TWO
- Early return pattern
- Protected over private
- Flag violations

### 6. Quality Gate Validation

Run quality gate commands from planning file:

**Execute each command:**
```bash
docker/sdk testing codecept run -c codeception.yml
docker/sdk cli vendor/bin/phpstan analyze
```

**Parse results:**
- Exit code 0 = pass
- Non-zero = fail, capture errors

**Categorize failures:**
- Test failures → Critical drift
- Type errors → High drift
- Style violations → Medium drift

## Drift Severity Classification

| Severity | Description | Examples |
|----------|-------------|----------|
| **Critical** | Acceptance criteria not met, feature broken | Missing functionality, tests failing, API contract violated |
| **High** | Technical requirements violated, architectural issues | Wrong layer usage, missing Transfer objects, incorrect dependencies |
| **Medium** | Pattern violations, maintainability concerns | Naming convention violations, missing documentation, code duplication |
| **Low** | Style issues, minor deviations | Formatting inconsistencies, minor optimization opportunities |

## Drift Report Format

```markdown
# Implementation Review Report

## Summary
- Total drift items: X
- Critical: X | High: X | Medium: X | Low: X

## Critical Drift

### [C-001] Missing acceptance criteria implementation
**Severity:** Critical
**Reference:** PRD, User Story 2, Scenario "Select currency from cart page"
**Issue:** No test found for currency selection persistence
**Affected files:** None (missing test file)
**Proposed fix:** Create test file at /path/to/CurrencySelectionTest.php with testGivenUserSelectsEurWhenNavigatingToCheckoutThenEurPersists()

### [C-002] Quality gate failure
**Severity:** Critical
**Reference:** Planning file, Quality Gates section
**Issue:** Static analysis reports 3 errors in CustomerFacade.php
**Affected files:** /path/to/CustomerFacade.php:42, :67, :89
**Proposed fix:** Add return type hints and fix nullable property access

## High Drift

### [H-001] Transfer object mismatch
**Severity:** High
**Reference:** TRD, Section "Transfer Objects", CustomerTransfer
**Issue:** TRD specifies emailVerified property as boolean, implemented as string
**Affected files:** /path/to/customer.transfer.xml:23
**Proposed fix:** Change type="string" to type="bool" in transfer definition

### [H-002] Missing Facade method
**Severity:** High
**Reference:** TRD, Section "Facade Methods", verifyEmailToken()
**Issue:** TRD specifies verifyEmailToken() method, not found in CustomerFacade
**Affected files:** /path/to/CustomerFacade.php (missing method)
**Proposed fix:** Add verifyEmailToken(string $token): bool method to CustomerFacade

## Medium Drift

### [M-001] Naming convention violation
**Severity:** Medium
**Reference:** Documentation, Customer/Zed/docs, Section "Naming Conventions"
**Issue:** Method named validateToken() should be validateEmailVerificationToken()
**Affected files:** /path/to/CustomerValidator.php:45
**Proposed fix:** Rename method to follow documented convention

### [M-002] Pattern deviation
**Severity:** Medium
**Reference:** Documentation, Customer/Zed/docs, Section "Business Logic Patterns"
**Issue:** Business logic in Facade method (should be in Business model)
**Affected files:** /path/to/CustomerFacade.php:67-89
**Proposed fix:** Extract logic to CustomerEmailVerifier business model

## Low Drift

### [L-001] Missing inline documentation
**Severity:** Low
**Reference:** CLAUDE.md, Section "Comments"
**Issue:** Non-obvious business logic lacks explanation comment
**Affected files:** /path/to/CustomerEmailVerifier.php:34
**Proposed fix:** Add comment explaining 24-hour expiration logic

## Validation Summary
✓ All planned files created: 12/12
✓ All planned modifications made: 8/8
✗ 2 acceptance criteria lack test coverage
✗ 1 TRD technical requirement not met
✗ 3 pattern violations detected
✓ No unexpected files created (scope maintained)
```

## Parameters

### Input Parameters

**prd_path** (required)
- Type: string
- Description: Absolute path to PRD file
- Validation: File must exist

**planning_path** (required)
- Type: string
- Description: Absolute path to planning file
- Validation: File must exist

**trd_path** (optional)
- Type: string
- Description: Absolute path to TRD file if exists
- Validation: If provided, file must exist

**implementation_path** (required)
- Type: string
- Description: Root path of implementation to review
- Validation: Directory must exist

## Outputs

### No Drift Output

```
Implementation Validated ✓

Summary:
✓ All 12 planned files exist
✓ All 8 planned modifications made
✓ All 5 test files created with correct test methods
✓ All 8 acceptance criteria have test coverage
✓ All 3 TRD technical requirements met
✓ All documentation patterns followed
✓ Quality gates passed

Validation Details:
- Structural: ✓ Complete
- Acceptance Criteria: ✓ All covered
- Technical Requirements: ✓ All met
- Patterns: ✓ All followed
- Quality Gates: ✓ All passed

Implementation is ready for Pull Request.
```

### Drift Detected Output

```
Implementation Drift Detected

Summary:
- Total drift items: 7
- Critical: 2 | High: 2 | Medium: 2 | Low: 1

Drift Report: /path/to/drift-report-[timestamp].md

Critical Issues:
[C-001] Missing test for currency selection persistence (PRD User Story 2)
[C-002] Static analysis errors in CustomerFacade.php

High Issues:
[H-001] Transfer object type mismatch (TRD mismatch)
[H-002] Missing Facade method verifyEmailToken()

Recommendation: Invoke fix-implementation-drift skill to address drift items.
```

## Error Handling

### Error: PRD File Not Found

```
Error: Cannot load PRD file

Path: /path/to/nonexistent.prd.md
Reason: File not found

Review cannot proceed without PRD.
Please verify PRD path is correct.
```

### Error: Planning File Not Found

```
Error: Cannot load planning file

Path: /path/to/nonexistent-plan.md
Reason: File not found

Review cannot proceed without planning file.
Please verify planning file path is correct.
```

### Error: Parse Error in PRD

```
Error: Cannot parse acceptance criteria in PRD

File: /path/to/feature.prd.md
Section: User Story 2
Issue: Acceptance criteria not in Gherkin format

Expected format:
Scenario: [description]
  Given [context]
  When [action]
  Then [result]

Found: Bullet-point list instead of Gherkin scenarios

Please fix PRD format and re-run review.
```

### Warning: TRD Not Found

```
Warning: TRD file not found (skipping TRD validation)

Path: /path/to/feature.trd.md
Impact: Cannot validate Transfer objects, Facade methods, or module dependencies

Validation will proceed without TRD checks.
```

### Warning: Documentation Not Found

```
Warning: Referenced documentation not found

Path: /path/to/Customer/Zed/resources/docs/README.md
Impact: Cannot validate documented patterns

Pattern validation will be skipped for this module.
```

## Integration Points

### Triggered By

- **plan-integration skill**: Automatically invoked after successful implementation
- **User**: Manual invocation for ad-hoc review
- **Main Flow Step 3.2**: After implementation phase
- **Variant B per-story**: After each user story implementation

### Triggers

**If drift detected:**
- Present drift report to user
- Ask if user wants to invoke `fix-implementation-drift` skill

**If no drift:**
- Report success
- Implementation ready for PR

### Uses

- **PRD**: Source of acceptance criteria
- **TRD**: Source of technical requirements (if exists)
- **Planning file**: Source of file specifications and quality gates
- **Documentation**: Source of patterns and conventions
- **Quality gates**: Commands to execute for validation

## Implementation Notes

### Gherkin Scenario Matching

**Scenario text:**
```
Scenario: Select currency from cart page
  Given I am on the cart page with items in USD
  When I select EUR from the currency dropdown
  Then all prices update to EUR within 500 milliseconds
```

**Test method patterns to match:**
- `testGivenCartPageInUsdWhenSelectEurThenPricesUpdate()`
- `testGivenOnCartPageWithUsdWhenSelectEurThenPricesUpdateWithin500Ms()`
- `testGivenCartInUsdWhenCurrencyChangedToEurThenPricesUpdate()`

**Matching algorithm:**
- Extract key terms from Given/When/Then
- Normalize to camelCase
- Check test method name contains key terms in order
- Allow flexible phrasing but maintain semantic meaning

### Pattern Deviation Detection

**Example documentation pattern:**
```markdown
## Business Logic Pattern

Business logic should be in Business/ layer models, not in Facade.

Facade methods should:
1. Call factory to get business model
2. Call business model method
3. Return result

Example:
```php
// CustomerFacade.php
public function verifyEmail(CustomerTransfer $customer): CustomerTransfer
{
    return $this->getFactory()
        ->createCustomerEmailVerifier()
        ->verify($customer);
}
```
```

**Deviation detection:**
```php
// CustomerFacade.php - VIOLATION
public function verifyEmail(CustomerTransfer $customer): CustomerTransfer
{
    // Business logic directly in Facade (should be in Business model)
    if ($customer->getEmailVerificationToken() === null) {
        throw new Exception('No token');
    }

    $customer->setEmailVerified(true);

    return $this->getRepository()->save($customer);
}
```

**Detection logic:**
- Check Facade methods for business logic (if statements, loops, complex operations)
- Flag methods with more than 3 lines (excluding factory call pattern)
- Suggest extracting to Business model

## Example Usage

### Example 1: Clean Implementation

```
User: "Review implementation against planning file"

AI: [Invokes review-integration skill]
AI: "Loading review context...
     ✓ PRD loaded: EmailVerification.prd.md
     ✓ Planning loaded: EmailVerification-plan.md
     ✓ TRD loaded: EmailVerification-trd.md
     ✓ Documentation loaded: Customer/Zed/resources/docs/README.md

     Validating implementation...
     ✓ All 12 planned files exist
     ✓ All 5 modifications made
     ✓ All 8 test files created
     ✓ All 8 acceptance criteria have test coverage
     ✓ All 3 TRD requirements met
     ✓ All documentation patterns followed
     ✓ Quality gates passed

     Implementation Validated ✓
     No drift detected. Ready for Pull Request."
```

### Example 2: Drift Detected

```
User: "Review implementation"

AI: [Invokes review-integration skill]
AI: "Loading review context...
     ✓ PRD, TRD, Planning, Documentation loaded

     Validating implementation...
     ✓ All 12 planned files exist
     ✓ All 5 modifications made
     ✓ All 8 test files created
     ✗ Found 4 drift items (1 Critical, 2 High, 1 Medium)

     Generating drift report...

     Implementation Drift Detected

     Summary:
     - Total drift items: 4
     - Critical: 1 | High: 2 | Medium: 1 | Low: 0

     Critical Issues:
     [C-001] Missing test for 'Currency selection persists through checkout' scenario

     High Issues:
     [H-001] Transfer object type mismatch: emailVerified should be bool, is string
     [H-002] Facade method signature mismatch: missing return type hint

     Medium Issues:
     [M-001] Business logic in Facade (should be in Business model)

     Drift report saved to: drift-report-2026-01-27-143022.md

     Would you like me to invoke fix-implementation-drift to address these issues?"
```

### Example 3: TRD Not Available

```
User: "Review implementation against PRD and planning"

AI: [Invokes review-integration without TRD]
AI: "Loading review context...
     ✓ PRD loaded
     ✓ Planning loaded
     ⚠ TRD not provided (skipping TRD validation)
     ✓ Documentation loaded

     Validating implementation...
     [Validation proceeds without TRD checks]

     Implementation Validated ✓ (with limitations)
     No drift detected in areas checked.

     Note: TRD validation skipped (no TRD provided).
     Transfer objects, Facade signatures, and module dependencies not validated."
```

## Future Enhancements

Potential improvements for future versions:

1. **Visual diff reports**: Generate side-by-side comparison of expected vs actual
2. **Auto-fix suggestions**: Use AI to generate specific code fixes for drift
3. **Severity customization**: Allow teams to customize severity thresholds
4. **Performance analysis**: Check if implementation meets performance requirements from PRD
5. **Security checks**: Validate security requirements from PRD
6. **Coverage metrics**: Report test coverage percentages
7. **Historical tracking**: Track drift patterns over time for process improvement

## Related Skills

- **plan-integration**: Invokes this skill after implementation complete
- **fix-implementation-drift**: Invoked when this skill detects drift
- **prd-to-planning**: Creates planning files this skill validates against

## Status

This skill specification is complete and ready for implementation.

**Implementation requirements:**
- PRD/TRD/Planning file parsers
- Gherkin scenario matcher
- Pattern validation logic
- Quality gate executor
- Drift report generator
- Integration with fix-implementation-drift skill

---

**Last Updated:** 2026-01-27

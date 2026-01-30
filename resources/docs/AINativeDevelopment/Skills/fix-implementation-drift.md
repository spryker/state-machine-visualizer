# Skill Specification: fix-implementation-drift

**Status:** 📋 Specification Only - Not Yet Implemented

This skill doesn't exist yet. This document serves as the specification for future implementation.

## Purpose

Correct implementation drift detected by review-integration skill. Operates in approval-per-fix mode, presenting findings and proposed fixes to developer before applying changes.

## Skill Metadata

```yaml
name: fix-implementation-drift
description: Use when correcting implementation drift after review-integration detects inconsistencies. Presents each drift finding with proposed fix, waits for approval, then applies changes.
```

## Core Workflow

```mermaid
graph TD
    start((Receive Drift Report))
    sort_by_severity[Sort Drift Items:<br/>1. Critical<br/>2. High<br/>3. Medium<br/>4. Low]

    next_drift[Select Next Drift Item]
    present_drift[Present to Developer:<br/>• Issue description<br/>• Reference PRD/TRD/Planning<br/>• Affected files<br/>• Proposed fix]

    wait_approval[/Wait for Developer Approval/]

    dev_decision{Developer Decision?}

    apply_fix[Apply Proposed Fix]
    apply_alt[Apply Alternative Fix<br/>from developer]
    skip_drift[Skip This Drift Item<br/>note reason]

    validate_fix[Validate Fix:<br/>• Run tests<br/>• Check affected files<br/>• Verify no new issues]

    fix_valid{Fix Valid?}
    report_issue[Report Validation Issue<br/>to Developer]

    mark_fixed[Mark Drift Item Fixed]
    more_drift{More Drift Items?}

    re_review[Re-run review-integration:<br/>Check for remaining/new drift]

    clean{All Drift Resolved?}

    done((Drift Correction Complete))
    escalate{{Escalate:<br/>Some drift remains<br/>after fixes}}

    start --> sort_by_severity
    sort_by_severity --> next_drift
    next_drift --> present_drift
    present_drift --> wait_approval
    wait_approval --> dev_decision

    dev_decision -->|approve| apply_fix
    dev_decision -->|alternative| apply_alt
    dev_decision -->|skip| skip_drift

    apply_fix --> validate_fix
    apply_alt --> validate_fix
    skip_drift --> more_drift

    validate_fix --> fix_valid
    fix_valid -->|yes| mark_fixed
    fix_valid -->|no| report_issue
    report_issue --> wait_approval

    mark_fixed --> more_drift
    more_drift -->|yes| next_drift
    more_drift -->|no| re_review

    re_review --> clean
    clean -->|yes| done
    clean -->|no| escalate
```

## Key Responsibilities

### 1. Drift Item Processing

Process drift items from review-integration report:

**Sort by severity:**
1. Critical (acceptance criteria not met, feature broken)
2. High (technical requirements violated, architectural issues)
3. Medium (pattern violations, maintainability concerns)
4. Low (style issues, minor deviations)

**Present one at a time:**
- Show full context for drift item
- Reference to PRD/TRD/Planning/Documentation
- Affected files
- Proposed fix with code changes
- Wait for explicit approval

### 2. Developer Approval Workflow

Support four developer responses:

**1. Approve** - Apply proposed fix exactly:
```
Developer: "approve"
```
- Apply the proposed fix without modifications
- Use Edit tool for existing files
- Use Write tool for new files
- Follow coding standards (CLAUDE.md)

**2. Alternative** - Developer provides different approach:
```
Developer: "alternative - Add test to existing CheckoutTest.php instead of creating new file"
```
- Parse alternative fix approach from developer
- Implement alternative instead of proposed fix
- Validate alternative fix same as proposed

**3. Skip** - Developer decides not to fix:
```
Developer: "skip - This scenario is covered by integration tests"
```
- Mark drift item as skipped
- Record reason for skipping
- Include in escalation report if needed
- Move to next drift item

**4. Clarify** - Developer has questions:
```
Developer: "clarify - Where are the existing checkout tests located?"
```
- Answer developer's question with context
- Provide additional information
- Wait for subsequent decision (approve/alternative/skip)

### 3. Fix Application

Apply approved fix to codebase:

**For file modifications:**
- Use Read tool to get current content
- Use Edit tool for exact string replacement
- Preserve formatting and style
- Apply CLAUDE.md coding standards

**For file creation:**
- Use Write tool for new files
- Follow module/layer conventions
- Apply patterns from documentation
- Use proper templates

**For test creation:**
- Follow Codeception patterns
- Use given/when/then naming
- Implement Arrange/Act/Assert/Expect structure
- Keep tests concise (max 3 lines per section)

**For refactoring:**
- Extract business logic to Business models
- Keep Facade methods thin (factory call + delegate)
- Use early return pattern
- Minimize nesting

### 4. Fix Validation

Validate each fix after application:

**Run tests affected by fix:**
- If test file modified/created, run that test
- If business logic changed, run related tests
- Parse test output for pass/fail

**Check affected files:**
- Verify fix actually applied
- Check no syntax errors introduced
- Verify coding standards followed

**Verify no new issues:**
- Run static analysis on affected files
- Check no new warnings/errors
- Verify fix didn't break related code

**If validation fails:**
- Report issue to developer
- Ask for guidance:
  - Try different approach?
  - Revert fix?
  - Continue anyway?

### 5. Iterative Re-Review

After all drift items processed:

**Re-run review-integration:**
- Same PRD/TRD/Planning/Documentation
- Check if fixes resolved drift
- Check if fixes created new drift

**Analyze results:**
- All drift resolved? → Success
- Some drift remains? → Continue or escalate
- New drift created? → Continue or escalate

**Maximum iterations:**
- Default: 3 re-review cycles
- If drift persists after max iterations, escalate
- Generate escalation report with details

## Drift Presentation Format

Present each drift item with full context:

```markdown
═══════════════════════════════════════════════════════════════
Drift Item [C-001] (Critical)
═══════════════════════════════════════════════════════════════

**Issue:** Missing acceptance criteria implementation

**Reference:**
- PRD: /path/to/EmailVerification.prd.md
- Section: User Story 2
- Scenario: "Currency selection persists through checkout"

**Problem:**
No test found for currency selection persistence. The PRD specifies:

```gherkin
Scenario: Currency selection persists through checkout
  Given I have selected EUR as my currency on the cart page
  When I navigate to the checkout page
  Then the checkout page displays all prices in EUR
  And my currency selection is preserved
```

**Affected Files:**
- Missing: /path/to/tests/PyzTest/Functional/Checkout/CurrencySelectionTest.php

**Proposed Fix:**
Create test file at /path/to/tests/PyzTest/Functional/Checkout/CurrencySelectionTest.php

Test implementation:
```php
<?php

namespace PyzTest\Functional\Checkout;

use Codeception\Test\Unit;

class CurrencySelectionTest extends Unit
{
    public function testGivenEurSelectedOnCartWhenNavigatingToCheckoutThenEurPersists(): void
    {
        // Arrange
        $this->tester->amOnPage('/cart');
        $this->tester->selectCurrency('EUR');

        // Act
        $this->tester->click('Proceed to Checkout');

        // Assert
        $this->tester->seeCurrentUrlEquals('/checkout');
        $this->tester->seeCurrency('EUR');
    }
}
```

**Approve this fix?**
Commands: approve | alternative <description> | skip <reason> | clarify <question>
```

## Parameters

### Input Parameters

**drift_report** (required)
- Type: object
- Description: Drift report from review-integration skill
- Contains: List of drift items with severity, references, affected files

**prd_path** (required)
- Type: string
- Description: Path to PRD for reference during fixes
- Validation: File must exist

**planning_path** (required)
- Type: string
- Description: Path to planning file for reference
- Validation: File must exist

**trd_path** (optional)
- Type: string
- Description: Path to TRD if exists
- Validation: If provided, file must exist

**max_iterations** (optional, default: 3)
- Type: integer
- Range: 1-10
- Description: Max re-review cycles before escalation

## Outputs

### Success Output

All drift resolved through fixes or skips:

```
Drift Correction Complete ✓

Summary:
- Drift items fixed: 5
- Drift items skipped: 2 (with documented reasons)
- Re-review cycles: 2

Fixed Drift:
✓ [C-001] Missing test for currency selection persistence
✓ [H-001] Transfer object type mismatch
✓ [H-002] Missing Facade method verifyEmailToken()
✓ [M-001] Naming convention violation
✓ [M-002] Business logic in Facade extracted to Business model

Skipped Drift:
⊘ [M-003] Code duplication (developer decision: acceptable for now)
⊘ [L-001] Minor formatting (developer decision: not worth fixing)

Re-review validation:
✓ No remaining drift detected
✓ No new drift introduced

Implementation is now validated and ready for Pull Request.
```

### Partial Output

Some drift fixed, some skipped:

```
Drift Correction Partial Complete

Summary:
- Drift items fixed: 3
- Drift items skipped: 2
- Remaining drift: 0
- Re-review cycles: 1

Fixed items and skipped items listed above match success output format.

Implementation validated with acknowledged skips.
Ready for Pull Request with noted limitations.
```

### Escalation Output

Drift persists after max iterations:

```
Drift Correction Escalation Required

After 3 re-review iterations, some drift remains unresolved.

## Fixed Drift (5 items)
✓ [C-001] Missing acceptance criteria implementation
✓ [H-001] Transfer object mismatch
✓ [H-002] Facade method signature incorrect
✓ [M-001] Naming convention violation
✓ [M-002] Missing inline documentation

## Skipped Drift (2 items)
⊘ [M-003] Code duplication (developer decision: acceptable for now)
⊘ [L-001] Minor formatting (developer decision: not worth fixing)

## Persistent Drift (1 item)
✗ [C-002] Quality gate failure persists after fix attempts

### [C-002] Details
**Issue:** Static analysis reports undefined property access
**Fix Attempts:**
1. Added property declaration → new error: type mismatch
2. Fixed type mismatch → new error: nullable violation
3. Added null check → original error returned

**Analysis:**
The property access pattern in CustomerFacade.php appears to have
deeper architectural issues. Each fix resolves one error but exposes
another, suggesting the underlying design needs reconsideration.

**Recommendation:**
Manual investigation needed for CustomerFacade.php property access pattern.
Consider:
- Reviewing Transfer object design
- Checking for missing Transfer properties
- Validating entity-to-transfer mapping

## Next Steps
Manual developer intervention required for [C-002].
Consider scheduling architectural review session.
```

## Error Handling

### Error: Fix Application Failed

```
Error: Cannot apply proposed fix

Drift Item: [C-001]
Fix: Create test file at /path/to/CurrencySelectionTest.php
Reason: Directory /path/to/ does not exist

Recommendation:
- Create directory first: mkdir -p /path/to/
- Verify planning file paths are correct
- Re-run fix-implementation-drift

Current status: Paused at drift item [C-001]
```

### Error: Fix Validation Failed

```
Error: Fix validation failed

Drift Item: [C-001]
Fix applied: Created CurrencySelectionTest.php
Validation issue: Test file created but test fails

Test output:
[Test failure details]

What would you like to do?
1. Try alternative approach
2. Revert fix and skip this drift item
3. Continue to next drift item anyway (not recommended)
```

### Error: Parse Alternative Fix Failed

```
Error: Cannot parse alternative fix

Developer input: "alternative - fix it differently"

The alternative fix description is too vague.

Please provide specific details:
- Which files to modify
- What changes to make
- Example code if applicable

Example: "alternative - Add test to existing CheckoutTest.php as new method testGivenEurSelectedOnCartWhenNavigatingToCheckoutThenEurPersists"
```

## Approval Modes

### Mode 1: Approve

Developer approves proposed fix exactly as presented:

```
Developer: "approve"

AI: "Applying fix for drift item [C-001]...
     ✓ Created /path/to/CurrencySelectionTest.php
     ✓ Test method testGivenEurSelectedOnCartWhenNavigatingToCheckoutThenEurPersists() added
     ✓ Running tests... PASSED
     ✓ Running static analysis... CLEAN

     Drift item [C-001] resolved.
     Moving to next drift item [H-001]..."
```

### Mode 2: Alternative

Developer provides alternative fix approach:

```
Developer: "alternative - Instead of creating new test file, add test method to existing tests/Functional/Checkout/CheckoutTest.php"

AI: "Understood. Applying alternative fix:

     ✓ Reading tests/Functional/Checkout/CheckoutTest.php
     ✓ Adding test method testGivenEurSelectedOnCartWhenNavigatingToCheckoutThenEurPersists()
     ✓ Running tests... PASSED

     Drift item [C-001] resolved with alternative fix.
     Moving to next drift item [H-001]..."
```

### Mode 3: Skip

Developer decides not to fix drift item:

```
Developer: "skip - This scenario is covered by integration tests in CartIntegrationTest.php, unit test would be redundant"

AI: "Noted. Skipping drift item [C-001].

     Reason: Covered by integration tests, unit test redundant
     Reference: CartIntegrationTest.php

     This will be noted in the final report.
     Moving to next drift item [H-001]..."
```

### Mode 4: Clarify

Developer asks questions before deciding:

```
Developer: "clarify - Where are the existing checkout tests located? I want to see if this fits better there."

AI: "Existing checkout tests are located at:

     Functional tests:
     - tests/Functional/Checkout/CheckoutTest.php (14 test methods)
     - tests/Functional/Checkout/PaymentTest.php (8 test methods)

     Unit tests:
     - tests/Unit/Checkout/CheckoutFacadeTest.php (12 test methods)

     The proposed test is a functional test (tests user flow through pages).
     It would fit in tests/Functional/Checkout/CheckoutTest.php alongside
     other checkout flow tests.

     Would you like to:
     - approve (create new CurrencySelectionTest.php)
     - alternative (add to CheckoutTest.php)
     - skip (if covered elsewhere)"

Developer: "alternative - add to CheckoutTest.php"

AI: [Proceeds with alternative fix]
```

## Integration Points

### Triggered By

- **review-integration skill**: Automatically invoked when drift detected
- **User**: Manual invocation with drift report
- **Main Flow Step 4.3**: After drift presented to developer

### Triggers

**After successful completion:**
- No further triggers (drift resolved)

**After escalation:**
- Manual developer intervention required
- May trigger architectural review session

### Uses

- **PRD**: Reference for acceptance criteria context
- **TRD**: Reference for technical requirements context
- **Planning file**: Reference for file specifications
- **Documentation**: Reference for patterns when fixing
- **review-integration skill**: Re-invoked after fixes to validate

## Implementation Notes

### Coding Standards to Apply

From CLAUDE.md:
- Constants use type hints
- Interfaces have doc-blocks, implementations use @inherit
- Minimize doc-blocks (only for array types or non-obvious code)
- Always add new line before PHP statements
- Max nesting level is TWO
- Always use early return over if/else
- Prefer sprintf over string concatenation
- Prefer protected over private

### Test Patterns to Follow

From CLAUDE.md:
- Use Codeception framework
- Method naming: `testGiven[Context]When[Action]Then[ExpectedResult]`
- Expressive test method names with proper grammar
- Four-part structure: Arrange, Act, Assert, Expect
- Max three lines of code per test body (use helpers if needed)
- Setup per test method (never global setup)

### Business Logic Extraction Pattern

When fixing "business logic in Facade" drift:

**Before (drift):**
```php
// CustomerFacade.php
public function verifyEmail(CustomerTransfer $customer): CustomerTransfer
{
    if ($customer->getEmailVerificationToken() === null) {
        throw new Exception('No token');
    }

    if ($customer->getEmailVerificationTokenExpiresAt() < new DateTime()) {
        throw new Exception('Token expired');
    }

    $customer->setEmailVerified(true);

    return $this->getRepository()->save($customer);
}
```

**After (fixed):**
```php
// CustomerFacade.php
public function verifyEmail(CustomerTransfer $customer): CustomerTransfer
{
    return $this->getFactory()
        ->createCustomerEmailVerifier()
        ->verify($customer);
}

// Business/EmailVerifier/CustomerEmailVerifier.php
protected function verify(CustomerTransfer $customer): CustomerTransfer
{
    if ($customer->getEmailVerificationToken() === null) {
        throw new CustomerVerificationException('No token');
    }

    if ($customer->getEmailVerificationTokenExpiresAt() < new DateTime()) {
        throw new CustomerVerificationException('Token expired');
    }

    $customer->setEmailVerified(true);

    return $this->entityManager->save($customer);
}
```

## Example Usage

### Example 1: All Fixes Approved

```
AI: "Starting drift correction for 4 items...

     ═══════════════════════════════════════════════════════════════
     Drift Item [C-001] (Critical)
     ═══════════════════════════════════════════════════════════════
     Issue: Missing test for currency selection persistence
     [Full presentation with proposed fix]
     Approve this fix? (approve/alternative/skip/clarify)"

Developer: "approve"

AI: "✓ Applied fix for [C-001]
     ✓ Tests passed

     ═══════════════════════════════════════════════════════════════
     Drift Item [H-001] (High)
     ═══════════════════════════════════════════════════════════════
     Issue: Transfer object type mismatch
     [Full presentation]
     Approve this fix?"

Developer: "approve"

AI: "✓ Applied fix for [H-001]
     ✓ Tests passed

     [... continues for remaining items ...]

     All drift items processed. Re-running review-integration...

     ✓ Re-review complete: No drift detected
     ✓ Implementation validated

     Drift Correction Complete ✓"
```

### Example 2: Mix of Approve, Alternative, Skip

```
AI: "[C-001] Missing test for currency selection persistence
     [Presentation]"

Developer: "alternative - Add to existing CheckoutTest.php"

AI: "✓ Alternative applied for [C-001]
     ✓ Tests passed

     [H-001] Transfer object type mismatch
     [Presentation]"

Developer: "approve"

AI: "✓ Applied fix for [H-001]

     [M-001] Code duplication in payment handlers
     [Presentation]"

Developer: "skip - Acceptable for now, will refactor in separate ticket"

AI: "⊘ Skipped [M-001] with reason noted

     [M-002] Missing inline documentation
     [Presentation]"

Developer: "approve"

AI: "✓ Applied fix for [M-002]

     All drift items processed. Re-running review-integration...

     ✓ Re-review complete: No drift detected
     ✓ Skipped items documented

     Drift Correction Complete ✓ (with 1 acknowledged skip)"
```

### Example 3: Escalation After Max Iterations

```
AI: "[C-001] Missing test
     [Fixed successfully]

     [C-002] Static analysis error in CustomerFacade.php:42
     Proposed fix: Add return type hint"

Developer: "approve"

AI: "✓ Fix applied
     ✗ New error: Property not defined

     Re-running review-integration...
     Drift remains: [C-002]

     [C-002] Property not defined
     Proposed fix: Add property declaration"

Developer: "approve"

AI: "✓ Fix applied
     ✗ New error: Type mismatch

     Re-running review-integration...
     Drift remains: [C-002]

     [C-002] Type mismatch
     Proposed fix: Change property type"

Developer: "approve"

AI: "✓ Fix applied
     ✗ Original error returned: Missing return type hint

     Re-running review-integration...
     Drift remains: [C-002]

     Max iterations reached (3). Escalating.

     Escalation Report:
     - Fixed: 1 item ([C-001])
     - Persistent: 1 item ([C-002])

     Analysis: Fixes for [C-002] resolve one error but expose another,
     suggesting deeper architectural issue.

     Recommendation: Manual investigation of CustomerFacade.php
     property access patterns required."
```

## Future Enhancements

Potential improvements for future versions:

1. **Batch fix mode**: Apply all Critical fixes without approval for trusted patterns
2. **Learning mode**: Remember developer preferences for similar drift items
3. **Suggested alternatives**: AI proposes multiple fix approaches
4. **Impact analysis**: Show which other code might be affected by fix
5. **Preview mode**: Show diff before applying fix
6. **Undo support**: Rollback last fix if validation fails
7. **Pattern library**: Build library of common fixes for common drift

## Related Skills

- **review-integration**: Generates drift reports this skill processes
- **plan-integration**: Original implementation that may have created drift
- **prd-to-planning**: Planning files referenced during drift correction

## Status

This skill specification is complete and ready for implementation.

**Implementation requirements:**
- Drift report parser
- Interactive approval workflow
- Fix application logic (create/modify files)
- Fix validation (run tests, check files)
- Re-review orchestration
- Escalation report generator

---

**Last Updated:** 2026-01-27

# Variant B: No Planning File

Step-by-step implementation variant that skips planning file creation and proceeds directly to implementing user stories one at a time, starting from public API down to business logic.

## When to Use This Variant

See [DecisionMatrix](../DecisionMatrix.md) to determine if this variant is appropriate for your situation.

## Key Differences from Main Flow

| Aspect | Main Flow | Variant B |
|--------|-----------|-----------|
| **Planning file** | Generated and reviewed upfront | Skipped entirely |
| **File mapping** | All files mapped before implementation | Discovered per story |
| **Implementation approach** | Autonomous batch (all stories) | Interactive per story |
| **Review timing** | After all stories complete | After each story |
| **Flexibility** | Low (follows plan) | High (adapt per story) |
| **Speed** | Faster overall (parallel work) | Slower (serial work) |
| **Scope clarity** | High (upfront mapping) | Low (emergent) |

## Process Diagram

```mermaid
graph TD
    feature_requests[/Feature Requests/]
    create_prd[PM: Create PRD<br/>product-requirement-document skill]
    pm_review[PM: Review & Refine PRD]

    arch_review_gate{Pull in Architect?}
    arch_review[Architect: Review & Refine PRD]

    trd_gate{Need TRD?}
    create_trd[Architect/Dev: Create TRD]

    skip_planning[*** SKIP PLANNING FILE ***<br/>Proceed directly to implementation]

    impl_story[AI/Developer: Implement User Story<br/>Step-by-step, Public API → Business Logic]
    story_review[AI: Review Story Implementation<br/>review-integration skill]
    story_drift{Drift Detected?}
    present_story_drift[AI: Present Story Drift<br/>& Proposed Fixes]
    dev_approve_story_fix[Developer: Approve Fixes]
    fix_story_drift[AI: Fix Story Drift<br/>fix-implementation-drift skill]

    more_stories{More User Stories?}

    final_review[AI: Review Full Implementation<br/>review-integration skill]
    final_drift{Drift Detected?}
    present_final_drift[AI: Present Final Drift<br/>& Proposed Fixes]
    dev_approve_final[Developer: Approve Fixes]
    fix_final_drift[AI: Fix Final Drift<br/>fix-implementation-drift skill]

    create_pr[Developer: Create Pull Request]
    gh_review[Team: GitHub PR Review]
    done((Done))

    feature_requests --> create_prd
    create_prd --> pm_review
    pm_review --> arch_review_gate
    arch_review_gate -->|yes| arch_review
    arch_review_gate -->|no| trd_gate
    arch_review --> trd_gate

    trd_gate -->|yes| create_trd
    trd_gate -->|no| skip_planning
    create_trd --> skip_planning

    skip_planning --> impl_story
    impl_story --> story_review
    story_review --> story_drift

    story_drift -->|yes| present_story_drift
    story_drift -->|no| more_stories
    present_story_drift --> dev_approve_story_fix
    dev_approve_story_fix --> fix_story_drift
    fix_story_drift --> story_review

    more_stories -->|yes<br/>next story| impl_story
    more_stories -->|no| final_review

    final_review --> final_drift
    final_drift -->|yes| present_final_drift
    final_drift -->|no| create_pr
    present_final_drift --> dev_approve_final
    dev_approve_final --> fix_final_drift
    fix_final_drift --> final_review

    create_pr --> gh_review
    gh_review --> done
```

## Modified Implementation Phase

### Per-Story Implementation Approach

Instead of generating a planning file, implement each user story in order using the **Public API → Business Logic** approach.

#### Step 1: Read User Story from PRD
Read the next user story and its acceptance criteria from the PRD.

**Example:**
```markdown
### User Story 1: Email Verification Token Generation

**As a** customer
**I want to** receive an email verification token when I register
**So that** I can verify my email address

**Acceptance Criteria:**

Scenario: Generate verification token on customer registration
  Given a new customer registers with email "user@example.com"
  When the registration is complete
  Then a verification token is generated
  And the token is stored in the database
  And the token expires in 24 hours
```

#### Step 2: Implement Public API Layer
Start with the entry point - Facade, Controller, or API Resource.

**For Zed (Backend):**
1. Create or modify Facade method
2. Define method signature from acceptance criteria
3. Add facade method documentation

**For Yves (Frontend):**
1. Create or modify Controller action
2. Define route and form handling
3. Add controller documentation

**For Glue (API):**
1. Create or modify Resource class
2. Define API endpoint and request/response structure
3. Add API documentation

**Example (Zed Facade):**
```php
// src/Pyz/Zed/Customer/Business/CustomerFacade.php

/**
 * Generates email verification token for customer.
 *
 * @param \Generated\Shared\Transfer\CustomerTransfer $customerTransfer
 *
 * @return \Generated\Shared\Transfer\CustomerTransfer
 */
public function generateEmailVerificationToken(CustomerTransfer $customerTransfer): CustomerTransfer
{
    return $this->getFactory()
        ->createCustomerEmailVerifier()
        ->generateVerificationToken($customerTransfer);
}
```

#### Step 3: Implement Business Logic Layer
Create business models that implement the functionality.

**Business layer pattern:**
1. Create business model in `Business/` directory
2. Implement business logic in model methods
3. Use repository for persistence (don't query directly)
4. Return Transfer objects

**Example:**
```php
// src/Pyz/Zed/Customer/Business/EmailVerifier/CustomerEmailVerifier.php

protected function generateVerificationToken(CustomerTransfer $customerTransfer): CustomerTransfer
{
    $token = $this->tokenGenerator->generate();
    $expiresAt = (new DateTime())->modify('+24 hours');

    $customerTransfer->setEmailVerificationToken($token);
    $customerTransfer->setEmailVerificationTokenExpiresAt($expiresAt);

    return $this->customerRepository->saveCustomer($customerTransfer);
}
```

#### Step 4: Implement Persistence Layer (If Needed)
If acceptance criteria requires data persistence:

1. Modify schema XML (if table changes needed)
2. Add repository methods for reading
3. Add entity manager methods for writing
4. Run Propel commands

**Example:**
```xml
<!-- src/Pyz/Zed/Customer/Persistence/Propel/Schema/spy_customer.schema.xml -->
<column name="email_verification_token" type="VARCHAR" size="255" />
<column name="email_verification_token_expires_at" type="TIMESTAMP" />
```

#### Step 5: Create Tests for Acceptance Criteria
Create test file with methods matching acceptance criteria scenarios.

**Test naming:** `testGiven[Context]When[Action]Then[ExpectedResult]`

**Example:**
```php
// tests/PyzTest/Zed/Customer/Business/CustomerFacadeTest.php

public function testGivenNewCustomerRegistersWhenRegistrationCompleteThenVerificationTokenGenerated(): void
{
    // Arrange
    $customerTransfer = (new CustomerTransfer())
        ->setEmail('user@example.com');

    // Act
    $result = $this->tester->getFacade()->generateEmailVerificationToken($customerTransfer);

    // Assert
    $this->assertNotNull($result->getEmailVerificationToken());
    $this->assertNotNull($result->getEmailVerificationTokenExpiresAt());
}
```

#### Step 6: Review Story Implementation
After implementing the story, use `review-integration` skill to validate against PRD acceptance criteria.

**Validation checks:**
- Acceptance criteria test exists
- Test actually tests the criteria (not just exists)
- Facade/Controller/Resource method exists
- Business logic implements requirements
- Persistence layer correct (if needed)
- Quality gates pass

#### Step 7: Fix Drift (If Detected)
If drift detected, use `fix-implementation-drift` skill with approval-per-fix.

#### Step 8: Move to Next Story
Repeat steps 1-7 for the next user story in the PRD.

### Final Validation Pass

After all user stories implemented:

1. **Run full review-integration** on complete implementation
2. **Check for cross-story issues:**
   - Duplicate code between stories
   - Missing integration points
   - Inconsistent patterns
3. **Fix any final drift** using fix-implementation-drift skill
4. **Run quality gates** on full implementation

## Risks and Mitigation

### Risk 1: Missing Cross-Story Dependencies
**Problem:** Without upfront planning, dependencies between stories may be missed.

**Mitigation:**
- Read ALL user stories before starting
- Note potential dependencies
- Implement stories in logical order (foundation first)
- Final validation catches missing integration

### Risk 2: Slower Overall Implementation
**Problem:** Per-story review adds overhead vs. batch implementation.

**Mitigation:**
- Use Variant B only for small features (1-2 stories)
- Accept slower pace in exchange for flexibility
- For 3+ stories, use Main Flow instead

### Risk 3: Architectural Drift
**Problem:** Without planning, architectural decisions made per-story may be inconsistent.

**Mitigation:**
- Create TRD if architecture important (Step 1.4)
- Review architecture after first story before continuing
- Final validation catches architectural inconsistencies

### Risk 4: Cognitive Load on Developer
**Problem:** Developer must maintain mental model of full feature without written plan.

**Mitigation:**
- Use Variant B only for simple features
- Take notes during implementation
- Use TRD as architecture reference
- Switch to Main Flow if complexity grows

## Speed Comparison

### Time Investment
- **Planning phase**: 0 minutes (skipped)
- **Per-story implementation**: 15-30 minutes per story
- **Per-story review**: 5-10 minutes per story
- **Final validation**: 10-20 minutes

### Main Flow Time (for comparison)
- **Planning phase**: 30-60 minutes
- **Batch implementation**: 20-40 minutes total
- **Single review**: 10-15 minutes
- **Drift correction**: 10-20 minutes

### Net Difference
- **Variant B faster for**: 1-2 story features
- **Main Flow faster for**: 3+ story features

### Example: 1 Story Feature
- **Variant B**: ~30 minutes (15 impl + 5 review + 10 final)
- **Main Flow**: ~60 minutes (30 planning + 20 impl + 10 review)
- **Winner**: Variant B (2x faster)

### Example: 5 Story Feature
- **Variant B**: ~120 minutes (75 impl + 25 review + 20 final)
- **Main Flow**: ~80 minutes (40 planning + 25 impl + 15 review)
- **Winner**: Main Flow (30% faster)

## When Variant B Works Well

**Success indicators:**
- ✅ 1-2 user stories total
- ✅ Single file or small set of related files
- ✅ Clear requirements that fit in developer's head
- ✅ Prototype/spike work
- ✅ Developer prefers interactive over autonomous

**Example successful scenarios:**
- Add validation rule to form (1 story, 2 files)
- Fix bug with new test (1 story, 1-2 files)
- Add export format (1 story, 2-3 files)
- Create prototype feature for demo

## When Variant B Fails

**Failure indicators:**
- ❌ Discovering dependencies mid-implementation
- ❌ Asking same architecture questions multiple times
- ❌ Implementation taking much longer than expected
- ❌ Confusion about scope or approach
- ❌ Need to show plan to stakeholders

**What to do if Variant B failing:**
1. STOP implementation
2. Document current state (what's implemented, what remains)
3. Create planning file from remaining user stories
4. Switch to Main Flow for remaining work
5. Note lessons learned for future

## Fallback to Main Flow

**Switching from Variant B to Main Flow:**

If complexity grows or dependencies emerge:

1. **Document current state:**
   - Which user stories completed
   - Which files created/modified
   - Current architecture decisions
2. **Create planning file for remaining work:**
   - Use `prd-to-planning` for remaining user stories
   - Note what's already implemented
3. **Continue with Main Flow:**
   - Follow planning file for remaining stories
   - Final review covers all work (completed + new)

## Integration with Main Flow

Variant B modifies Main Flow significantly:
- **Phase 1 (Requirements)**: Same as Main Flow
- **Phase 2 (Planning)**: SKIPPED entirely
- **Phase 3 (Implementation)**: MODIFIED - per-story interactive instead of batch autonomous
- **Phase 4 (Drift Correction)**: Per-story AND final pass
- **Phase 5 (PR)**: Same as Main Flow

## Example Workflow

**Scenario:** Add email format validation to customer registration form

**Assessment:**
- User stories: 1 (validate email format)
- Files: 2 (form class, test)
- Complexity: Low
- Decision: Use Variant B

**Execution:**

```
Developer: "Implement user story from customer-email-validation.prd.md step-by-step"

AI: "Reading User Story 1: Email Format Validation

     Implementing public API layer:
     - Modifying CustomerForm to add email validator
     [Shows code]

     Implementing business logic:
     - Adding EmailFormatValidator service
     [Shows code]

     Creating tests:
     - testGivenInvalidEmailWhenFormSubmittedThenValidationErrorShown
     [Shows code]

     Running quality gates... ✓ Passed

     Reviewing story implementation..."

AI: [Uses review-integration skill]
AI: "✓ Acceptance criteria met
     ✓ Test covers scenario
     ✓ Quality gates passed
     No drift detected."

Developer: "No more user stories. Create PR."

AI: [Final validation pass]
AI: "✓ Full implementation validated
     Ready for PR creation."

Developer: [Creates PR]
Done.
```

**Time taken:** ~25 minutes (Main Flow would take ~45-50 minutes)

## Decision Checklist

Before choosing Variant B, verify:

- [ ] Feature has 1-2 user stories (3+ use Main Flow)
- [ ] Requirements fit in developer's head
- [ ] No complex cross-module dependencies
- [ ] Not team collaboration (no planning contract needed)
- [ ] Developer comfortable with interactive approach
- [ ] Prototype or exploratory work acceptable
- [ ] No need to estimate scope upfront
- [ ] Willing to accept slower pace for flexibility
- [ ] Prepared to switch to Main Flow if complexity grows

**If ANY checkbox indicates otherwise, use Main Flow instead.**

## Summary

Variant B trades planning for flexibility:
- **No upfront planning overhead**
- **Interactive step-by-step guidance**
- **Per-story validation catches issues early**
- **Slower overall for multi-story features**
- **Best for 1-2 story features**

**Use for small changes where planning overhead outweighs benefit.**

**For 3+ stories, Main Flow is faster.**

---

**Related Documentation:**
- [Main Flow](../MainFlow.md) - Complete workflow with planning
- [Decision Matrix](../DecisionMatrix.md) - Choosing the right workflow
- [Variant A: Skip Documentation](VariantA-SkipDocumentation.md)
- [Variant C: Emergency Hotfix](VariantC-EmergencyHotfix.md)
- [Variant D: Documentation First](VariantD-DocumentationFirst.md)

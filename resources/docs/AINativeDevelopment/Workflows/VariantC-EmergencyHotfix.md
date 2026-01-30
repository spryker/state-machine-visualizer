# Variant C: Emergency Hotfix

Streamlined workflow for production bugs with customer impact. Fast-track process with minimal documentation and mandatory follow-up for proper fix via Main Flow.

## When to Use This Variant

See [DecisionMatrix](../DecisionMatrix.md) to determine if this variant is appropriate for your situation.

## Key Differences from Main Flow

| Aspect | Main Flow | Variant C |
|--------|-----------|-----------|
| **PRD** | Full user stories with acceptance criteria | Minimal: root cause, impact, fix approach |
| **Architect review** | Optional | Skipped |
| **TRD** | Optional | Skipped |
| **Planning** | Full file with all paths | Single-file targeted plan |
| **Documentation checks** | Mandatory search and prompts | Skipped entirely |
| **Implementation** | Autonomous with quality gates | Fast autonomous with basic validation |
| **Review** | Full validation against PRD/TRD | Focused on fix correctness |
| **PR review** | Standard process | Expedited with priority |
| **Follow-up** | None | MANDATORY ticket for proper fix |

## Process Diagram

```mermaid
graph TD
    prod_bug[/Production Bug<br/>Customer Impact/]
    assess_emergency{Developer: Assess<br/>• Root cause clear?<br/>• Rollback viable?<br/>• Forward fix needed?}

    minimal_prd[Developer: Create Minimal PRD<br/>• Root cause<br/>• Impact scope<br/>• Fix approach<br/>• Rollback plan]

    hotfix_plan[AI: Generate Single-File Plan<br/>• Files to modify<br/>• Specific changes<br/>• Test validation<br/>*** NO DOC CHECK ***]

    approve_approach[Developer/On-Call: Approve Approach]

    implement_fix[AI: Implement Fix<br/>plan-integration skill]

    run_tests[AI: Run Tests<br/>• Unit tests<br/>• Integration tests<br/>• Smoke tests]
    tests_pass{Tests Pass?}

    review_fix[AI: Review Fix<br/>review-integration skill]
    drift_detected{Drift Detected?}
    present_drift[AI: Present Drift<br/>& Proposed Fixes]
    approve_drift_fix[Developer: Approve Fixes]
    fix_drift[AI: Fix Drift<br/>fix-implementation-drift skill]

    create_hotfix_pr[Developer: Create Hotfix PR<br/>• Label: HOTFIX<br/>• Skip CI checks if needed<br/>• Alert reviewers]
    expedited_review[Team: Expedited Review<br/>Focus on bug fix correctness]
    merge_hotfix[Merge & Deploy]

    create_followup[Developer: Create Follow-up Ticket<br/>• Proper fix via Main Flow<br/>• Root cause analysis<br/>• Prevention measures]

    done((Done))
    rollback[Rollback Instead]

    prod_bug --> assess_emergency
    assess_emergency -->|rollback viable| rollback
    assess_emergency -->|forward fix| minimal_prd

    minimal_prd --> hotfix_plan
    hotfix_plan --> approve_approach
    approve_approach --> implement_fix

    implement_fix --> run_tests
    run_tests --> tests_pass
    tests_pass -->|no<br/>fix tests| implement_fix
    tests_pass -->|yes| review_fix

    review_fix --> drift_detected
    drift_detected -->|yes| present_drift
    drift_detected -->|no| create_hotfix_pr
    present_drift --> approve_drift_fix
    approve_drift_fix --> fix_drift
    fix_drift --> review_fix

    create_hotfix_pr --> expedited_review
    expedited_review --> merge_hotfix
    merge_hotfix --> create_followup
    create_followup --> done

    rollback --> done
```

## Detailed Process

### Phase 1: Emergency Assessment

#### Step 1.1: Assess Emergency
Developer or on-call engineer assesses the situation.

**Questions:**
1. Is root cause clearly identified?
2. Is rollback viable?
3. Would rollback be faster than forward fix?
4. Is fix scope narrow (1-3 files)?
5. Is customer impact active NOW?

**If rollback viable and faster:**
- Execute rollback
- Investigate root cause offline
- Use Main Flow for proper fix
- Skip Variant C entirely

**If forward fix needed:**
- Proceed to minimal PRD

#### Step 1.2: Create Minimal PRD
Developer creates streamlined PRD focused on the fix.

**Minimal PRD structure:**
```markdown
# Hotfix: [Bug Description]

## Root Cause
[What caused the bug - specific file/line/logic]

## Customer Impact
- Users affected: [count/percentage]
- Business impact: [revenue/reputation/compliance]
- Severity: [Critical/High]
- Started: [timestamp]

## Fix Approach
[Specific change to make - one paragraph, be explicit]

## Rollback Plan
[How to revert if fix causes issues]

## Testing Validation
- [ ] Unit test: [specific test]
- [ ] Integration test: [specific scenario]
- [ ] Smoke test: [production-like validation]

## Files to Modify
- [absolute path to file 1]
- [absolute path to file 2]
- [absolute path to file 3]
```

**Example:**
```markdown
# Hotfix: Null Pointer in CartFacade.php Causing Checkout Crash

## Root Cause
CartFacade::calculateTotal() at line 147 does not check if cartTransfer is null.
When user has empty cart and navigates directly to checkout URL, null cart causes crash.

## Customer Impact
- Users affected: ~50-100 per hour (5% of checkout attempts)
- Business impact: $5,000 estimated revenue loss per hour
- Severity: Critical
- Started: 2026-01-27 10:30 UTC

## Fix Approach
Add null check at beginning of calculateTotal() method.
If cartTransfer is null, return empty total (0.00) instead of attempting calculation.

## Rollback Plan
Revert commit with: git revert [commit-sha]
Deploy takes ~5 minutes

## Testing Validation
- [ ] Unit test: testGivenNullCartWhenCalculateTotalThenReturnsZero
- [ ] Integration test: Navigate to checkout with empty cart, verify no crash
- [ ] Smoke test: Complete normal checkout flow, verify totals still calculate

## Files to Modify
- /path/to/src/Pyz/Zed/Cart/Business/CartFacade.php
- /path/to/tests/PyzTest/Zed/Cart/Business/CartFacadeTest.php
```

**Storage location:** Same as normal PRD (`resources/prd/Hotfix/[bug-description].prd.md`)

### Phase 2: Minimal Planning

#### Step 2.1: AI Generates Single-File Plan
AI generates targeted plan for specific files to modify.

**No documentation checks** - skip entirely for speed.

**Planning file structure:**
```markdown
# Hotfix Plan: [Bug Description]

## Files to Modify

**File:** [absolute path]
**Current issue:** [What's wrong]
**Change needed:** [Specific modification]
**Why:** [Why this fixes root cause]

## Tests to Create/Modify

**File:** [absolute path]
**Test method:** testGiven[Context]When[Action]Then[ExpectedResult]
**Validates:** [What acceptance criteria this covers]

## Commands to Run
```bash
[Commands after implementation]
```

## Quality Gates
```bash
[Test commands]
[Static analysis commands]
```
```

**Example:**
```markdown
# Hotfix Plan: Null Pointer in CartFacade

## Files to Modify

**File:** /path/to/src/Pyz/Zed/Cart/Business/CartFacade.php
**Current issue:** Line 147 calculateTotal() assumes cartTransfer is never null
**Change needed:**
```php
public function calculateTotal(CartTransfer $cartTransfer): CartTransfer
{
    if ($cartTransfer === null || $cartTransfer->getItems()->count() === 0) {
        return (new CartTransfer())->setTotals(new TotalsTransfer());
    }

    // existing calculation logic...
}
```
**Why:** Null check prevents crash when cart is empty

## Tests to Create

**File:** /path/to/tests/PyzTest/Zed/Cart/Business/CartFacadeTest.php
**Test method:** testGivenNullCartWhenCalculateTotalThenReturnsZero
**Validates:** Empty cart returns zero total without crash

## Commands to Run
```bash
docker/sdk cli console cache:clear
```

## Quality Gates
```bash
docker/sdk testing codecept run -c codeception.yml tests/PyzTest/Zed/Cart/
docker/sdk cli vendor/bin/phpstan analyze src/Pyz/Zed/Cart/
```
```

#### Step 2.2: Developer Approves Approach
On-call developer or team lead approves the fix approach before implementation.

**Approval checklist:**
- [ ] Root cause correctly identified
- [ ] Fix addresses root cause
- [ ] Fix scope minimal (only what's needed)
- [ ] No architectural changes
- [ ] Rollback plan viable
- [ ] Tests cover the fix

### Phase 3: Implementation

#### Step 3.1: AI Implements Fix
AI implements the fix following the hotfix plan.

**Implementation priorities:**
1. **Correctness** - Fix must solve the problem
2. **Minimalism** - Change only what's necessary
3. **Safety** - Don't introduce new issues
4. **Testability** - Add test for the fix

**NOT priorities for hotfix:**
- Refactoring surrounding code
- Optimizing performance
- Adding features
- Cleaning up tech debt

#### Step 3.2: Run Tests
AI runs tests to validate the fix.

**Test priority:**
1. **New test for the fix** - Must pass
2. **Related unit tests** - Must still pass
3. **Integration tests** - Should pass (may skip if slow)
4. **Full test suite** - Skip for hotfix (run in CI)

**If tests fail:**
- Fix test failures (up to 3 attempts)
- If still failing, escalate to developer

#### Step 3.3: Review Fix
Use `review-integration` skill to validate fix against minimal PRD.

**Focused validation:**
- Fix addresses root cause stated in PRD
- Test covers the fix scenario
- No new issues introduced
- Quality gates pass

**Drift correction:**
If drift detected, use `fix-implementation-drift` with approval.

### Phase 4: Hotfix PR

#### Step 4.1: Create Hotfix PR
Developer creates GitHub Pull Request with HOTFIX label.

**PR requirements:**
- **Label:** HOTFIX (for visibility and tracking)
- **Title:** Short, clear description of bug fixed
- **Body:** Link to minimal PRD, root cause, fix approach
- **Alert:** Tag reviewers explicitly for expedited review

**Example:**
```bash
gh pr create --label HOTFIX --title "Fix null pointer in CartFacade causing checkout crash" --body "$(cat <<'EOF'
## Emergency Hotfix

**Root Cause:** CartFacade::calculateTotal() doesn't check for null cart
**Customer Impact:** ~50-100 users per hour unable to checkout
**Severity:** Critical

**Fix:** Added null check at beginning of calculateTotal()
**Tests:** Added testGivenNullCartWhenCalculateTotalThenReturnsZero

**PRD:** resources/prd/Hotfix/cart-null-pointer.prd.md
**Hotfix Plan:** resources/plan/Hotfix/cart-null-pointer-plan.md

@team-lead @on-call-engineer - Expedited review requested
EOF
)"
```

#### Step 4.2: Expedited Review
Team conducts focused review with urgency.

**Review focus:**
- ✅ Fix addresses stated root cause
- ✅ Change is minimal
- ✅ No new issues introduced
- ✅ Test covers the fix
- ✅ Rollback plan viable

**Review does NOT focus on:**
- ⊘ Code style (unless broken)
- ⊘ Surrounding code quality
- ⊘ Refactoring opportunities
- ⊘ Architectural improvements

**Approval criteria:**
- Fix correct
- Safe to deploy
- Rollback ready

#### Step 4.3: Merge and Deploy
After approval, merge immediately and deploy.

**Deployment:**
- Follow standard deployment process
- Monitor for issues
- Have rollback command ready
- Alert team that hotfix deployed

### Phase 5: Mandatory Follow-Up

#### Step 5.1: Create Follow-Up Ticket
**This step is MANDATORY** - Variant C creates technical debt that must be addressed.

**Follow-up ticket includes:**
```markdown
# Proper Fix: [Bug Description]

## Context
**Hotfix PR:** [link to hotfix PR]
**Root Cause:** [brief description]
**Current Fix:** [what hotfix did]

## Why Follow-Up Needed
- Hotfix skipped documentation checks
- Hotfix may not address underlying issues
- Technical debt from fast-track process
- Need comprehensive solution

## Proper Fix Requirements
1. Use Main Flow workflow
2. Create comprehensive PRD with acceptance criteria
3. Conduct root cause analysis
4. Identify prevention measures
5. Update documentation
6. Add regression tests

## Root Cause Analysis Questions
- Why did the bug occur?
- How did it reach production?
- What tests should have caught it?
- Are there similar issues elsewhere?

## Prevention Measures
- What validation should be added?
- What documentation should be updated?
- What monitoring should be added?
- What code patterns should be avoided?

## Assigned To
[Team lead or senior developer]

## Priority
[Based on whether hotfix was band-aid or proper fix]

## Target
[Within 1-2 sprints]
```

**Follow-up ticket creation timing:**
- Create IMMEDIATELY after hotfix merged
- Don't wait for retrospective
- Link to hotfix PR for context

## Risks and Mitigation

### Risk 1: Hotfix Doesn't Address Root Cause
**Problem:** Fast fix solves symptom but not underlying issue.

**Mitigation:**
- Mandatory follow-up ticket
- Root cause analysis in follow-up
- Main Flow for comprehensive solution

### Risk 2: Hotfix Introduces New Issues
**Problem:** Rushed implementation causes new bugs.

**Mitigation:**
- Approval-per-fix in drift correction
- Focused testing on fix
- Rollback plan ready
- Post-deployment monitoring

### Risk 3: Technical Debt Accumulation
**Problem:** Hotfix skips documentation and best practices.

**Mitigation:**
- Mandatory follow-up ticket
- Follow-up uses Main Flow (full documentation)
- Track hotfix count as team metric

### Risk 4: Hotfix Becomes Permanent
**Problem:** Follow-up ticket never addressed, hotfix becomes permanent.

**Mitigation:**
- Follow-up ticket priority set appropriately
- Link hotfix PR to follow-up ticket
- Track in team retrospectives
- Tech lead accountability for follow-up completion

## Speed Gain

**Estimated time savings: 60-80% vs Main Flow**

**Time comparison (for simple bug fix):**
- **Main Flow:** 60-90 minutes (planning + implementation + review + PR)
- **Variant C:** 15-25 minutes (minimal PRD + quick implementation + expedited review)

**Trade-off:**
- Technical debt created
- Follow-up work required (30-60 minutes later)
- Net savings still positive (~40% overall)

**Total cost:**
- **Variant C + Follow-up:** ~55-85 minutes
- **Main Flow only:** ~60-90 minutes
- **Benefit:** Customer impact stopped ~45-70 minutes earlier

## When Variant C Works Well

**Success indicators:**
- ✅ Root cause crystal clear
- ✅ Fix is minimal (1-3 lines of code)
- ✅ Test coverage easy to add
- ✅ No architectural implications
- ✅ Rollback straightforward

**Example successful scenarios:**
- Null pointer check missing
- Off-by-one error in loop
- Typo in configuration
- Missing validation
- Incorrect default value

## When Variant C Fails

**Failure indicators:**
- ❌ Root cause unclear during assessment
- ❌ Fix requires touching many files
- ❌ Architectural changes needed
- ❌ Tests reveal deeper issues
- ❌ Hotfix causes new problems

**What to do if Variant C failing:**
1. STOP hotfix process
2. Assess if rollback now viable
3. If yes: Rollback, use Main Flow offline
4. If no: Continue hotfix but escalate scope
5. Create high-priority follow-up ticket

## Decision Checklist

Before choosing Variant C, verify ALL must be TRUE:

- [ ] **Emergency:** Customers actively impacted NOW
- [ ] **Root cause clear:** Specific file/line/logic identified
- [ ] **Rollback not viable:** Or would take longer than forward fix
- [ ] **Narrow scope:** 1-3 files maximum
- [ ] **Simple fix:** No architectural changes needed
- [ ] **Testable:** Can add test quickly
- [ ] **Will create follow-up:** Committed to proper fix later

**If ANY checkbox is FALSE, do NOT use Variant C.**

## Alternatives to Variant C

**If emergency but checklist fails:**

### Alternative 1: Rollback + Main Flow
- Execute rollback immediately
- Customer impact stopped
- Use Main Flow offline for proper fix
- Deploy proper fix when ready

### Alternative 2: Feature Flag Disable
- Disable problematic feature via flag
- Customer impact mitigated
- Use Main Flow to fix
- Re-enable when fixed

### Alternative 3: Traffic Routing
- Route traffic away from broken service
- Use backup/fallback system
- Use Main Flow to fix
- Restore routing when fixed

## Post-Hotfix Review

After hotfix deployed and follow-up ticket created:

**Team retrospective questions:**
1. Was Variant C the right choice?
2. Could we have prevented this?
3. Did hotfix address root cause?
4. What should follow-up fix?
5. How do we prevent similar issues?

**Metrics to track:**
- Hotfix count per month
- Follow-up completion rate
- Time from hotfix to follow-up
- Hotfix-related incidents

## Summary

Variant C is the emergency-only workflow:
- **60-80% faster than Main Flow**
- **Creates technical debt**
- **MANDATORY follow-up required**
- **Use only for true emergencies**

**Before using Variant C, ask:**
- Is this a true emergency with active customer impact?
- Is rollback really not viable?
- Can we afford the technical debt?

**If answer is YES to all three, use Variant C.**

**If any answer is NO, use different workflow.**

---

**Related Documentation:**
- [Main Flow](../MainFlow.md) - Complete workflow for follow-up fixes
- [Decision Matrix](../DecisionMatrix.md) - Choosing the right workflow
- [Variant A: Skip Documentation](VariantA-SkipDocumentation.md)
- [Variant B: No Planning File](VariantB-NoPlanningFile.md)
- [Variant D: Documentation First](VariantD-DocumentationFirst.md)

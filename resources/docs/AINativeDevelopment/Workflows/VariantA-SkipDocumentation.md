# Variant A: Skip Documentation

Fast-track workflow that skips documentation discovery and creation steps. AI infers patterns from codebase exploration instead of reading established documentation.

## When to Use This Variant

See [DecisionMatrix](../DecisionMatrix.md) to determine if this variant is appropriate for your situation.

## Key Differences from Main Flow

| Aspect | Main Flow | Variant A |
|--------|-----------|-----------|
| **Documentation discovery** | MANDATORY search for module/layer docs | Skipped entirely |
| **Documentation prompts** | AI asks to create missing docs | No prompts, proceeds immediately |
| **Pattern source** | From documented conventions | Inferred from codebase exploration |
| **Planning phase** | Slower (doc search/creation) | Faster (skip doc checks) |
| **Knowledge transfer** | High (docs available) | Low (patterns implicit) |
| **Risk** | Lower (patterns explicit) | Medium (may miss conventions) |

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

    create_planning[AI: Generate Planning File<br/>prd-to-planning skill<br/>*** SKIP DOC CHECK ***]
    dev_review_plan[Developer/Architect:<br/>Review & Refine Planning]

    implement[AI: Implement<br/>plan-integration skill]
    review_impl[AI: Review Implementation<br/>review-integration skill]
    drift_detected{Drift Detected?}
    present_drift[AI: Present Drift Findings<br/>& Proposed Fixes]
    dev_approve_fix[Developer: Approve Fixes]
    fix_drift[AI: Fix Implementation Drift<br/>fix-implementation-drift skill]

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
    trd_gate -->|no| create_planning
    create_trd --> create_planning

    create_planning --> dev_review_plan

    dev_review_plan --> implement
    implement --> review_impl
    review_impl --> drift_detected

    drift_detected -->|yes| present_drift
    drift_detected -->|no| create_pr
    present_drift --> dev_approve_fix
    dev_approve_fix --> fix_drift
    fix_drift --> review_impl

    create_pr --> gh_review
    gh_review --> done
```

## Modified Planning Phase

### Step 2.1: AI Generates Planning File (No Doc Check)

When invoking `prd-to-planning` skill for Variant A, explicitly instruct AI to skip documentation checks:

**Example invocation:**
```
"Create planning file from /path/to/EmailVerification.prd.md.
Skip documentation discovery - infer patterns from codebase exploration."
```

**AI behavior:**
1. ❌ Does NOT search for module documentation
2. ❌ Does NOT search for layer-specific documentation
3. ❌ Does NOT prompt user to create missing documentation
4. ✅ Infers patterns using Glob, Grep, Read tools on existing code
5. ✅ Generates planning file based on observed patterns
6. ✅ Proceeds immediately to developer review

**Pattern inference approach:**
- Search for similar classes/files in target modules
- Extract naming conventions from existing code
- Identify architectural patterns from current implementation
- Follow observed layer responsibilities

### Step 2.2: Developer Reviews Planning Carefully

**Critical review areas for Variant A:**

Because patterns were inferred, not documented, the developer review is MORE important:

**Check:**
- ✅ Inferred patterns match team conventions
- ✅ File paths correct for module locations
- ✅ Layer responsibilities correct (not just copied from similar code)
- ✅ Naming conventions consistent with team standards
- ✅ No anti-patterns copied from existing code

**Red flags:**
- ⚠️ Patterns seem inconsistent with recent changes
- ⚠️ AI copied old/deprecated approaches
- ⚠️ Layer boundaries violated
- ⚠️ Missing integration points

**If patterns unclear during review:**
- STOP Variant A workflow
- Create documentation for affected modules
- Switch to Main Flow
- Regenerate planning file with documentation

## Risks and Mitigation

### Risk 1: Pattern Inconsistency
**Problem:** AI infers patterns from existing code, which may not reflect current team conventions or recent architectural decisions.

**Mitigation:**
- Developer thoroughly reviews planning file patterns
- PR review focuses on pattern adherence
- If patterns unclear, switch to Main Flow mid-stream

### Risk 2: Missing Documented Conventions
**Problem:** Team documented conventions exist but are ignored because doc check skipped.

**Mitigation:**
- Use Variant A only when confident patterns are implicit in code
- When in doubt, use Main Flow instead
- Review existing documentation before choosing Variant A

### Risk 3: Knowledge Transfer Gap
**Problem:** No documentation means future developers lack reference for established patterns.

**Mitigation:**
- Consider this technical debt
- Create documentation after feature complete (if patterns valuable)
- Use Main Flow for similar future features

### Risk 4: PR Review Burden
**Problem:** Without documented patterns, PR reviewers must catch inconsistencies.

**Mitigation:**
- Ensure PR reviewers familiar with module patterns
- Include team lead or architect in PR review
- Be prepared for more review iterations

## Speed Gain

**Estimated time savings: 20-40% in planning phase**

**Time saved:**
- Documentation discovery: ~5-15 minutes (depending on module count)
- Documentation reading: ~10-20 minutes (depending on doc complexity)
- Documentation creation: 0 minutes (not asked)

**Trade-off:**
- Increased developer review time (5-10 minutes)
- Potential increased PR review time (variable)
- Potential rework if patterns wrong (significant if occurs)

**Net gain is positive ONLY IF:**
- Patterns correctly inferred
- Developer review catches issues
- No rework required

## When Variant A Works Well

**Success indicators:**
- ✅ Team consensus on patterns (implicit or explicit)
- ✅ Codebase consistency high
- ✅ Recent similar features implemented
- ✅ Developer confident in module architecture
- ✅ PR reviewers experienced with modules

**Example successful scenarios:**
- Adding another payment provider (similar to existing ones)
- Adding another product attribute (pattern well-established)
- Adding another export format (existing exports follow pattern)

## When Variant A Fails

**Failure indicators:**
- ❌ PR review reveals pattern violations
- ❌ Developer uncertain during planning review
- ❌ Implementation requires multiple pattern discussions
- ❌ Similar features implemented differently
- ❌ Recent architectural changes not reflected in code

**What to do if Variant A failing:**
1. STOP implementation
2. Create documentation for affected modules
3. Regenerate planning file with documentation
4. Continue with Main Flow
5. Note: "Tried Variant A, switched to Main Flow due to pattern uncertainty"

## Fallback to Main Flow

**Switching from Variant A to Main Flow:**

At any point, if patterns unclear or inconsistencies emerge:

1. **Pause implementation**
2. **Create documentation:**
   - Use `module-documentation` skill for module-level docs
   - Use `feature-documentation` skill for feature-level docs
3. **Regenerate planning file:**
   - Use `prd-to-planning` with documentation discovery enabled
   - AI will now read and apply documented patterns
4. **Resume Main Flow:**
   - Continue with Main Flow process
   - Planning file now references documentation

**This is not a failure** - it's an adaptation based on discovered needs.

## Integration with Main Flow

Variant A follows Main Flow exactly EXCEPT:
- **Step 2.1 modified**: Skip documentation checks in planning generation
- **Step 2.2 emphasized**: Developer review more critical

All other steps identical:
- Requirements phase: Same as Main Flow
- Implementation phase: Same as Main Flow (plan-integration skill)
- Review phase: Same as Main Flow (review-integration skill)
- Drift correction: Same as Main Flow (fix-implementation-drift skill)
- PR phase: Same as Main Flow

## Example Workflow

**Scenario:** Add email notification for order shipped event

**Assessment:**
- Module: Mail (documentation exists, team familiar)
- Pattern: Similar to existing order notifications
- Complexity: Low (single module, established pattern)
- Decision: Use Variant A

**Execution:**

```
Developer: "Create planning file from order-shipped-notification.prd.md.
            Skip documentation discovery - infer patterns from existing order notifications."

AI: [Uses prd-to-planning skill, skips doc search]
AI: "Generated planning file based on patterns from existing order notification implementations.

     Observed patterns:
     - Mail templates in Mail/Presentation/templates/
     - Event subscribers in Mail/Business/EventSubscriber/
     - Transfer objects in Mail/Shared/Transfer/

     Planning file created: order-shipped-notification-plan.md"

Developer: [Reviews planning file]
Developer: "Patterns look correct. Approve plan."

AI: [Continues with Main Flow implementation phase]
AI: [plan-integration executes tasks]
AI: [review-integration validates]
AI: "Implementation complete, no drift detected."

Developer: [Creates PR]
Team: [Reviews PR, approves]
Done.
```

**Time saved:** ~20 minutes (doc discovery + doc reading)

## Decision Checklist

Before choosing Variant A, verify:

- [ ] Module documentation exists (or patterns are well-established in code)
- [ ] Team familiar with module patterns
- [ ] Recent similar features implemented consistently
- [ ] Not creating new modules or major refactors
- [ ] Not onboarding new team members
- [ ] Not establishing conventions for future features
- [ ] Confident patterns correctly inferrable from code
- [ ] Time-sensitive but not emergency (use Variant C for emergencies)
- [ ] Willing to accept risk of pattern inconsistency
- [ ] Prepared to switch to Main Flow if patterns unclear

**If ANY checkbox uncertain, use Main Flow instead.**

## Summary

Variant A trades documentation enforcement for speed:
- **20-40% faster planning phase**
- **Pattern consistency risk**
- **Knowledge transfer gap**
- **Increased review importance**

**Use when patterns clear, team confident, time matters.**

**When in doubt, use Main Flow.**

---

**Related Documentation:**
- [Main Flow](../MainFlow.md) - Complete workflow with documentation
- [Decision Matrix](../DecisionMatrix.md) - Choosing the right workflow
- [Variant B: No Planning File](VariantB-NoPlanningFile.md)
- [Variant C: Emergency Hotfix](VariantC-EmergencyHotfix.md)
- [Variant D: Documentation First](VariantD-DocumentationFirst.md)

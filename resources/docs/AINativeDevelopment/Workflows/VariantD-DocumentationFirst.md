# Variant D: Documentation First

Inverted workflow that creates or updates module documentation BEFORE PRD creation. Used when creating new modules or performing major refactors where patterns must be established first.

## When to Use This Variant

See [DecisionMatrix](../DecisionMatrix.md) to determine if this variant is appropriate for your situation.

## Key Differences from Main Flow

| Aspect | Main Flow | Variant D |
|--------|-----------|-----------|
| **Documentation timing** | After PRD, during planning | BEFORE PRD creation |
| **Pattern establishment** | PRD drives patterns | Patterns drive PRD |
| **PRD creation** | Based on requirements | Based on requirements AND established patterns |
| **Planning phase** | Documentation may be missing | Documentation guaranteed to exist |
| **Implementation phase** | Same | Faster (clear patterns) |
| **Upfront investment** | Lower | Higher (30-50% more time before coding) |
| **Implementation speed** | Standard | Faster (clear patterns to follow) |
| **Knowledge transfer** | High | Highest (patterns established upfront) |

## Process Diagram

```mermaid
graph TD
    feature_requests[/Feature Requests<br/>New module or major refactor/]
    assess_docs{Architect/Developer:<br/>Assess Documentation Needs}

    create_module_docs[AI/Architect: Create Module Docs<br/>module-documentation skill<br/>• Architecture patterns<br/>• Layer conventions<br/>• Examples]

    create_feature_docs[AI/Architect: Create Feature Docs<br/>feature-documentation skill<br/>• Domain concepts<br/>• Integration patterns<br/>• Dependencies]

    review_docs[Architect/Team: Review Docs<br/>• Patterns correct?<br/>• Examples clear?<br/>• Complete?]

    docs_approved{Docs Approved?}
    refine_docs[Refine Documentation]

    create_prd[PM: Create PRD<br/>References established patterns<br/>from documentation]
    pm_review[PM: Review & Refine PRD]

    arch_review_gate{Pull in Architect?}
    arch_review[Architect: Review & Refine PRD]

    trd_gate{Need TRD?}
    create_trd[Architect/Dev: Create TRD<br/>References documentation]

    create_planning[AI: Generate Planning File<br/>prd-to-planning skill<br/>*** DOCS ALREADY EXIST ***]
    doc_check{Documentation<br/>Missing?}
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

    feature_requests --> assess_docs
    assess_docs -->|new module| create_module_docs
    assess_docs -->|existing module,<br/>new feature| create_feature_docs

    create_module_docs --> review_docs
    create_feature_docs --> review_docs

    review_docs --> docs_approved
    docs_approved -->|no| refine_docs
    docs_approved -->|yes| create_prd
    refine_docs --> review_docs

    create_prd --> pm_review
    pm_review --> arch_review_gate
    arch_review_gate -->|yes| arch_review
    arch_review_gate -->|no| trd_gate
    arch_review --> trd_gate

    trd_gate -->|yes| create_trd
    trd_gate -->|no| create_planning
    create_trd --> create_planning

    create_planning --> doc_check
    doc_check -->|no docs exist| dev_review_plan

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

## Detailed Process

### Phase 0: Documentation Creation (NEW)

This phase comes BEFORE PRD creation in Variant D.

#### Step 0.1: Assess Documentation Needs
Architect and/or Developer assess what documentation is needed.

**Decision point:** What type of documentation?

**Create module documentation when:**
- New module being created
- Module has no documentation
- Module documentation severely outdated
- Major refactor changing module architecture

**Create feature documentation when:**
- Existing module, new feature domain
- Feature has complex integration patterns
- Feature spans multiple modules (document at feature level)

#### Step 0.2: Create Module Documentation (If Needed)
**Skill**: `module-documentation`

Create comprehensive module documentation covering all application layers.

**Module documentation includes:**
- **Module overview**: Purpose, responsibilities, boundaries
- **Architecture**: How layers interact, dependencies
- **Layer-specific patterns**:
  - **Zed**: Business logic patterns, facade conventions, persistence patterns
  - **Yves**: Controller patterns, form handling, theme structure
  - **Glue**: API resource patterns, request/response formatting
  - **Client**: Session management, Zed communication patterns
  - **Shared**: Transfer object conventions, constants usage
  - **Service**: Stateless utility patterns
- **Naming conventions**: Classes, methods, variables
- **Code examples**: Common operations with real code
- **Testing patterns**: How to test each layer
- **Integration points**: How module connects to other modules

**Storage location:**
- Module-level: `src/[Pyz/Spryker]/[ModuleName]/resources/docs/README.md`
- Layer-specific: `src/[Pyz/Spryker]/[ModuleName]/[Layer]/resources/docs/README.md`

**Example invocation:**
```
"Create module documentation for new PaymentStripe module.
Include Zed, Yves, and Glue layer patterns."

[AI uses module-documentation skill]
[AI creates comprehensive docs with patterns and examples]
```

#### Step 0.3: Create Feature Documentation (If Needed)
**Skill**: `feature-documentation`

Create feature-level documentation when feature spans modules or introduces new domain concepts.

**Feature documentation includes:**
- **Feature overview**: What the feature does, business value
- **Domain concepts**: Key entities, relationships, workflows
- **Integration patterns**: How feature integrates with existing features
- **API contracts**: Public interfaces, transfer objects
- **Configuration**: How to configure the feature
- **Data flow**: How data moves through the system
- **Dependencies**: What other features/modules required
- **Examples**: Common use cases with code

**Storage location:**
- Feature-level: `resources/docs/Features/[FeatureName]/README.md`

**Example invocation:**
```
"Create feature documentation for Multi-Currency Checkout.
Spans Cart, Checkout, and Payment modules."

[AI uses feature-documentation skill]
[AI creates feature docs with integration patterns]
```

#### Step 0.4: Review and Refine Documentation
Architect and team review the created documentation.

**Review checklist:**
- [ ] Architecture patterns clearly explained
- [ ] Code examples provided for common operations
- [ ] Layer responsibilities well-defined
- [ ] Naming conventions specified with examples
- [ ] Integration patterns documented with examples
- [ ] Dependencies and contracts clear
- [ ] Edge cases and error handling covered
- [ ] Examples are realistic and complete

**If refinement needed:**
- Update documentation based on feedback
- Add missing patterns or examples
- Clarify ambiguous sections
- Re-review until approved

**Approval criteria:**
- Team consensus on patterns
- Examples reflect actual intended usage
- Sufficient detail for implementation
- Clear enough for onboarding

### Phase 1: Requirements Gathering (MODIFIED)

#### Step 1.1: PM Creates PRD (With Pattern References)
Product Manager creates PRD, referencing established patterns from documentation.

**PRD creation with documentation:**
- PM reads module/feature documentation
- PRD user stories align with documented patterns
- Acceptance criteria reference documented conventions
- Technical feasibility validated against documented architecture

**Example:**
```markdown
### User Story 1: Process Payment via Stripe

**As a** customer
**I want to** pay with credit card via Stripe
**So that** my payment is processed securely

**Acceptance Criteria:**

Scenario: Process payment through Stripe gateway
  Given I am on the checkout payment page
  And Stripe payment method is available
  When I submit payment with valid credit card
  Then the payment is processed via Stripe API
  And payment follows the gateway pattern documented in PaymentStripe/Zed/docs
```

Notice: Acceptance criteria reference the documented pattern.

#### Remaining Steps: Same as Main Flow
- Step 1.2: PM reviews and refines PRD
- Step 1.3: Architect reviews PRD (optional)
- Step 1.4: Create TRD (optional, references documentation)

### Phase 2: Planning (GUARANTEED DOCUMENTATION)

#### Step 2.1: AI Generates Planning File
**Skill**: `prd-to-planning`

AI generates planning file, documentation discovery guaranteed to succeed.

**Documentation discovery:**
1. AI searches for module documentation → FOUND (created in Phase 0)
2. AI reads documentation and extracts patterns → SUCCESS
3. AI applies documented patterns to planning file → CONSISTENT

**No prompts for missing documentation** because documentation exists.

**Planning file quality:**
- Higher consistency (follows documented patterns)
- More complete (patterns established upfront)
- Fewer ambiguities (conventions documented)
- Faster generation (no doc creation delays)

#### Step 2.2: Developer Reviews Planning
Developer review focuses on adherence to documentation.

**Review questions:**
- Does planning file follow documented patterns?
- Are documented naming conventions applied?
- Are documented layer responsibilities respected?
- Are documented integration points addressed?

**If deviation from documentation:**
- Question: Is this intentional improvement or mistake?
- If improvement: Update documentation first, then planning
- If mistake: Correct planning to match documentation

### Phase 3: Implementation (FASTER)

Implementation follows Main Flow but benefits from clear patterns.

**Speed improvements:**
- Less ambiguity about "how to implement"
- Fewer questions during implementation
- Fewer pattern violations (documented conventions followed)
- Less drift detected in review (patterns clear)

**Estimated speed gain: 20-30% in implementation phase**

### Phase 4: Post-Implementation Documentation Update

After feature complete, update documentation with learnings.

#### Step 4.1: Review Documentation Against Reality
Compare documentation to actual implementation.

**Questions:**
- Did implementation follow documented patterns?
- Were documented patterns sufficient?
- Did new patterns emerge during implementation?
- Should documentation be updated?

#### Step 4.2: Update Documentation
Update documentation based on implementation learnings.

**Updates might include:**
- Add new patterns that emerged
- Add real code examples from implementation
- Document deviations with rationale
- Add edge cases discovered
- Update integration patterns if changed

#### Step 4.3: Document Deviations
If implementation deviated from documentation, document why.

**Deviation documentation:**
```markdown
## Pattern Deviation: Payment Processing

**Documented pattern:** Payment gateway calls should be synchronous

**Actual implementation:** Made payment gateway calls asynchronous

**Rationale:**
- Synchronous calls caused 3-5 second checkout delays
- Async processing improves user experience
- Added webhook handler for payment confirmation

**Recommendation:** Update pattern for future payment gateways
```

## Risks and Mitigation

### Risk 1: Upfront Time Investment
**Problem:** Creating documentation before PRD takes significant time (30-50% more upfront).

**Mitigation:**
- Use Variant D only when documentation value high
- Documentation amortizes over multiple similar features
- Implementation speed gains offset upfront cost
- Knowledge transfer value compounds over time

### Risk 2: Documentation Becomes Outdated
**Problem:** If not maintained, documentation becomes stale and misleading.

**Mitigation:**
- Update documentation after each implementation
- Link PRs to documentation (validate on review)
- Schedule documentation review cycles
- Treat docs as code (version control, PR reviews)

### Risk 3: Over-Documentation
**Problem:** Documenting things that change during implementation wastes effort.

**Mitigation:**
- Focus on architecture and patterns (stable)
- Avoid documenting implementation details (volatile)
- Use examples not exhaustive listings
- Document "why" not just "what"

### Risk 4: Patterns Don't Match Reality
**Problem:** Documented patterns don't work as expected during implementation.

**Mitigation:**
- Validate patterns with proof-of-concept if uncertain
- Update documentation when patterns fail
- Document deviations with rationale
- Use implementation learnings to improve patterns

## Speed Comparison

### Time Investment Breakdown

**Variant D:**
- Documentation creation: 60-90 minutes
- PRD creation: 30-45 minutes (same as Main Flow)
- Planning generation: 20-30 minutes (faster, docs exist)
- Implementation: 40-60 minutes (faster, patterns clear)
- Review & drift: 15-25 minutes (less drift)
- **Total: 165-250 minutes**

**Main Flow (for comparison):**
- PRD creation: 30-45 minutes
- Planning with doc discovery: 30-50 minutes
- Documentation creation (if needed): 30-60 minutes
- Implementation: 50-70 minutes
- Review & drift: 20-30 minutes
- **Total: 160-255 minutes**

**First Feature:**
- Variant D ≈ Main Flow (docs amortized over single feature)

**Second Similar Feature:**
- Variant D: ~105-160 minutes (reuse docs, no creation)
- Main Flow: ~160-255 minutes (may need docs again)
- **Variant D wins by ~40-60 minutes**

**Third Similar Feature:**
- Variant D: ~105-160 minutes
- Main Flow: ~160-255 minutes
- **Cumulative Variant D savings: ~110-180 minutes**

**Documentation value increases with:**
- Number of similar features
- Team size (more people benefit)
- Onboarding frequency (new developers)
- Module complexity (patterns more valuable)

## When Variant D Works Well

**Success indicators:**
- ✅ Creating new module from scratch
- ✅ Multiple similar features planned
- ✅ Team onboarding new members
- ✅ Cross-team collaboration
- ✅ Patterns need establishment
- ✅ Long-term module maintenance expected

**Example successful scenarios:**
- New payment gateway module (will add multiple providers)
- New export module (will add multiple formats)
- Major refactor (establish new patterns)
- New domain module (Customer, Product, Order)

## When Variant D Fails

**Failure indicators:**
- ❌ One-off feature with no similar future features
- ❌ Prototype that may be discarded
- ❌ Patterns emerge during implementation (can't predict upfront)
- ❌ Time pressure (upfront investment not viable)
- ❌ Single developer, no onboarding needs

**What to do if Variant D not working:**
- Switch to Main Flow mid-stream
- Keep created documentation (still valuable)
- Use lighter documentation (key patterns only)
- Focus on examples over exhaustive patterns

## Integration with Main Flow

Variant D extends Main Flow with Phase 0:
- **Phase 0 (NEW)**: Documentation creation and approval
- **Phase 1**: Requirements (PRD references documentation)
- **Phase 2**: Planning (documentation guaranteed to exist)
- **Phase 3**: Implementation (faster due to clear patterns)
- **Phase 4**: Drift correction (less drift expected)
- **Phase 5**: PR and post-implementation doc update

All skills used:
- **Phase 0**: `module-documentation`, `feature-documentation`
- **Phase 1**: `product-requirement-document`
- **Phase 2**: `prd-to-planning`
- **Phase 3**: `plan-integration`, `review-integration`, `fix-implementation-drift`

## Example Workflow

**Scenario:** Create new PaymentStripe module for Stripe payment processing

**Assessment:**
- New module (no existing code)
- Will add multiple Stripe features over time
- Team of 5 developers
- Complex payment patterns
- Decision: Use Variant D

**Execution:**

```
Architect: "Create module documentation for PaymentStripe module.
            Include Zed, Yves, and Glue layers with payment gateway patterns."

AI: [Uses module-documentation skill]
AI: "Created comprehensive module documentation:
     - PaymentStripe/resources/docs/README.md (module overview)
     - PaymentStripe/Zed/resources/docs/README.md (backend patterns)
     - PaymentStripe/Yves/resources/docs/README.md (frontend patterns)
     - PaymentStripe/Glue/resources/docs/README.md (API patterns)

     Documented patterns:
     - Gateway adapter pattern
     - Payment method registration
     - Transaction state management
     - Webhook handling
     - Error handling and retry logic

     Examples included for all common operations."

Team: [Reviews documentation, approves patterns]

PM: "Create PRD for basic Stripe credit card payment feature."

PM: [Creates PRD referencing documented gateway patterns]

AI: "Generate planning file from stripe-payment.prd.md"

AI: [Uses prd-to-planning skill]
AI: "Generated planning file. Documentation found and applied:
     - PaymentStripe patterns applied
     - Gateway adapter pattern used
     - All layer conventions followed"

Developer: [Reviews planning, approves]

AI: [Implements using plan-integration]
AI: [Reviews using review-integration]
AI: "Implementation complete. Minimal drift detected (all pattern-related, not logic)."

Developer: [Creates PR]
Team: [Reviews PR, notes excellent pattern consistency]
Done.
```

**Subsequent feature (Add PayPal to PaymentStripe):**
```
PM: "Create PRD for PayPal payment method."

PM: [Creates PRD, references same gateway patterns]

AI: "Generate planning file from paypal-payment.prd.md"

AI: [Uses prd-to-planning]
AI: "Generated planning file using existing PaymentStripe documentation.
     Gateway adapter pattern applied (same as Stripe)."

[Implementation proceeds smoothly with clear patterns]
```

**Time comparison:**
- First feature: ~180 minutes (includes doc creation)
- Second feature: ~110 minutes (reuses docs)
- Third feature: ~110 minutes (reuses docs)
- **Total: ~400 minutes for 3 features**

**Main Flow comparison:**
- ~170 minutes per feature × 3 = ~510 minutes
- **Variant D saves ~110 minutes over 3 features**

## Decision Checklist

Before choosing Variant D, verify:

- [ ] Creating new module OR major refactor
- [ ] Multiple similar features expected
- [ ] Team collaboration or onboarding needs
- [ ] Patterns can be established upfront
- [ ] Time for upfront documentation investment
- [ ] Documentation will be maintained
- [ ] Long-term module maintenance expected
- [ ] Value of clear patterns justifies time investment

**If most checkboxes TRUE, use Variant D.**
**If most FALSE, use Main Flow.**

## Summary

Variant D front-loads investment for long-term gain:
- **30-50% more upfront time (documentation creation)**
- **20-30% faster implementation (clear patterns)**
- **Pattern consistency across features**
- **Knowledge transfer benefits**
- **Value increases with each similar feature**

**Use when establishing conventions for the long term.**

**One-off features: Use Main Flow instead.**

---

**Related Documentation:**
- [Main Flow](../MainFlow.md) - Standard workflow after documentation exists
- [Decision Matrix](../DecisionMatrix.md) - Choosing the right workflow
- [Variant A: Skip Documentation](VariantA-SkipDocumentation.md)
- [Variant B: No Planning File](VariantB-NoPlanningFile.md)
- [Variant C: Emergency Hotfix](VariantC-EmergencyHotfix.md)

# Decision Matrix: Choosing the Right Workflow

This matrix provides feature-based criteria to inform workflow selection. The final decision is made by developer/architect judgment based on team context, expertise, timeline, and risk tolerance.

## Feature Complexity Criteria

Use these criteria to assess your feature and inform your workflow choice:

| Criterion | Low Complexity | Medium Complexity | High Complexity |
|-----------|----------------|-------------------|-----------------|
| **Modules Affected** | Single module | 2 modules | 3+ modules |
| **Application Layers** | Single layer (Zed OR Yves OR Glue) | 2 layers | 3+ layers |
| **Database Schema** | No changes | Modify existing tables | New tables or complex migrations |
| **API Changes** | No API changes | Modify existing endpoints | New API resources or breaking changes |
| **Transfer Objects** | Modify existing transfers | Add new transfers | Complex transfer hierarchies |
| **Dependencies** | No external dependencies | Existing module dependencies | New module/feature dependencies |
| **Business Logic** | Simple CRUD | Moderate business rules | Complex workflows or state machines |

## Workflow Recommendations

These are **considerations, not rules**. Developer/Architect judgment determines the final workflow choice.

```
┌─────────────────────────────────────────────────────────────┐
│ Consider These Factors:                                      │
│                                                              │
│ Main Flow → Most features, especially when:                  │
│   • Learning/onboarding new patterns                         │
│   • Cross-team collaboration needed                          │
│   • Establishing new module conventions                      │
│   • Default choice when unsure                               │
│                                                              │
│ Variant A (Skip Docs) → When:                               │
│   • Module docs already exist and are current                │
│   • Developer very familiar with module patterns             │
│   • Time-sensitive but not emergency                         │
│   • Established codebase with consistent patterns            │
│                                                              │
│ Variant B (No Planning) → When:                             │
│   • Very small changes (single file, clear requirements)     │
│   • Prototype or spike work                                  │
│   • Developer prefers step-by-step over upfront planning     │
│   • Requirements likely to evolve during implementation      │
│                                                              │
│ Variant C (Emergency Hotfix) → When:                        │
│   • Production bug affecting customers NOW                   │
│   • Rollback not viable, forward-fix required               │
│   • Clear root cause identified                              │
│   • Customer impact justifies technical debt                 │
│                                                              │
│ Variant D (Documentation First) → When:                     │
│   • New module being created                                 │
│   • Major refactor changing established patterns             │
│   • Module docs outdated or missing                          │
│   • Establishing conventions for similar future features     │
│                                                              │
└─────────────────────────────────────────────────────────────┘
```

## Decision Process

**Step 1: Assess Feature Complexity**
Use the criteria table above to understand your feature's complexity across multiple dimensions.

**Step 2: Consider Team Context**
- Team expertise with the modules involved
- Timeline constraints (realistic, not emergency)
- Risk tolerance for this feature
- Onboarding needs (new team members?)
- Documentation state (current? outdated? missing?)

**Step 3: Choose Workflow**
Select the workflow that balances speed, quality, documentation, and risk for YOUR specific context.

**Step 4: Adapt If Needed**
Workflows are not rigid. Switch mid-stream if circumstances change:
- Hotfix → Main Flow for comprehensive solution
- Skip Docs → Main Flow if patterns unclear
- No Planning → Main Flow if dependencies emerge

## Example Scenarios

### Scenario 1: Add Currency Selector to Checkout
**Assessment:**
- Modules: 3 (Checkout, Currency, Cart)
- Layers: 2 (Zed backend, Yves frontend)
- Schema: Modify existing (add currency column)
- API: No API changes
- Transfers: Add new CurrencyTransfer
- Dependencies: Existing Currency module
- Logic: Moderate (currency conversion rules)

**Considerations:**
- Medium-high complexity (3 modules, 2 layers)
- Existing modules have documentation
- Team familiar with Checkout module
- Not time-sensitive

**Recommendation:**
→ **Main Flow** (default for medium-high complexity)
OR
→ **Variant A** if team very confident and docs current

### Scenario 2: Fix Typo in Email Template
**Assessment:**
- Modules: 1 (Mail)
- Layers: 1 (Zed)
- Schema: No changes
- API: No API changes
- Transfers: No changes
- Dependencies: None
- Logic: None (text change only)

**Considerations:**
- Very low complexity (single file, text change)
- No patterns to follow
- Quick fix

**Recommendation:**
→ **Variant B (No Planning)** - Just fix it step-by-step
OR
→ Skip workflows entirely, make direct change

### Scenario 3: Production Bug - Checkout Crash on NULL Cart
**Assessment:**
- Impact: Customers cannot complete checkout
- Root cause: Missing null check in CartFacade.php
- Rollback: Not viable (deploy pipeline takes 2 hours)
- Forward fix: Add null check, clear fix approach

**Considerations:**
- Customer impact NOW
- Root cause identified
- Simple fix (1-2 files)
- Urgency justified

**Recommendation:**
→ **Variant C (Emergency Hotfix)** - Fast-track with mandatory follow-up

### Scenario 4: Create New Payment Provider Module
**Assessment:**
- Modules: 1 new (PaymentStripe)
- Layers: 3 (Zed backend, Yves frontend, Glue API)
- Schema: New tables (payment_transaction, payment_method)
- API: New Glue resources
- Transfers: Complex (PaymentTransfer, TransactionTransfer hierarchy)
- Dependencies: Payment module, existing integrations
- Logic: Complex (webhook handling, transaction states)

**Considerations:**
- High complexity (new module, 3 layers)
- No documentation exists (new module)
- Patterns need establishment for future payment providers
- Team collaboration required

**Recommendation:**
→ **Variant D (Documentation First)** - Establish patterns before implementation

### Scenario 5: Add Validation Rule to Existing Form
**Assessment:**
- Modules: 1 (Customer)
- Layers: 1 (Yves)
- Schema: No changes
- API: No API changes
- Transfers: No changes
- Dependencies: None
- Logic: Simple (email format validation)

**Considerations:**
- Low complexity (single file, simple logic)
- Module documentation exists
- Team familiar with validation patterns

**Recommendation:**
→ **Variant B (No Planning)** - Step-by-step implementation
OR
→ **Variant A** if want to use planning file

### Scenario 6: Refactor Customer Module Architecture
**Assessment:**
- Modules: 1 (Customer)
- Layers: 3 (Zed, Yves, Glue - all being refactored)
- Schema: No changes
- API: Method signatures changing
- Transfers: Restructuring
- Dependencies: Multiple modules depend on Customer
- Logic: Complex (business logic being reorganized)

**Considerations:**
- High complexity (architectural change)
- Existing documentation outdated
- Patterns changing
- Multiple teams affected

**Recommendation:**
→ **Variant D (Documentation First)** - Update docs to reflect new architecture, then implement

## Workflow Comparison Table

| Factor | Main Flow | Variant A | Variant B | Variant C | Variant D |
|--------|-----------|-----------|-----------|-----------|-----------|
| **Planning Phase** | Full | Full | Skip | Minimal | Full |
| **Documentation** | Enforce | Skip checks | Optional | Skip | Create first |
| **Implementation** | Autonomous | Autonomous | Step-by-step | Autonomous | Autonomous |
| **Validation** | Full review | Full review | Per-story review | Basic | Full review |
| **Speed** | Standard | 20-40% faster | Slow start, interactive | 60-80% faster | Slow start, fast impl |
| **Quality** | Highest | High | Medium-High | Medium | Highest |
| **Knowledge Transfer** | Excellent | Limited | Limited | Poor | Excellent |
| **Risk** | Lowest | Low-Medium | Medium | High | Lowest |
| **Best For** | Most features | Established modules | Small changes | Emergencies | New modules |

## Questions to Ask

Use these questions to guide your decision:

### Documentation Questions
- ❓ Does module documentation exist and is it current?
  - **YES** → Consider Variant A
  - **NO** → Consider Main Flow or Variant D

- ❓ Is this a new module?
  - **YES** → Consider Variant D
  - **NO** → Other workflows viable

- ❓ Are patterns being established for future similar features?
  - **YES** → Use Main Flow or Variant D
  - **NO** → Variants A or B viable

### Complexity Questions
- ❓ How many modules are affected?
  - **1 module** → Variants A, B possible
  - **2+ modules** → Main Flow or Variant D

- ❓ How many application layers?
  - **1 layer** → Variants A, B possible
  - **2+ layers** → Main Flow recommended

- ❓ Does this involve database schema changes?
  - **YES** → Main Flow recommended
  - **NO** → All workflows viable

- ❓ Are you creating new API endpoints?
  - **YES** → Main Flow recommended
  - **NO** → Other workflows viable

### Team Questions
- ❓ Is the team familiar with these modules?
  - **YES** → Variant A viable
  - **NO** → Main Flow recommended

- ❓ Are multiple teams collaborating?
  - **YES** → Main Flow (planning file serves as contract)
  - **NO** → Other workflows viable

- ❓ Is someone onboarding to this codebase?
  - **YES** → Main Flow or Variant D (documentation helps)
  - **NO** → Other workflows viable

### Timeline Questions
- ❓ Is this a production emergency affecting customers NOW?
  - **YES** → Variant C only
  - **NO** → Other workflows

- ❓ Is there time pressure but NOT an emergency?
  - **YES** → Consider Variant A or B
  - **NO** → Main Flow recommended

- ❓ Can you invest upfront time for faster implementation?
  - **YES** → Main Flow or Variant D
  - **NO** → Variant A or B

## Red Flags

Watch for these warning signs that suggest you've chosen the wrong workflow:

### Using Variant A (Skip Docs) when:
- ⚠️ Team asks "how should we structure this?"
- ⚠️ PR review reveals pattern inconsistencies
- ⚠️ Multiple approaches tried during implementation
- → **Switch to Main Flow**, create documentation

### Using Variant B (No Planning) when:
- ⚠️ Missing cross-story dependencies discovered
- ⚠️ Same question asked multiple times
- ⚠️ Implementation taking longer than expected
- → **Switch to Main Flow**, create planning file

### Using Variant C (Emergency Hotfix) when:
- ⚠️ Root cause still unclear
- ⚠️ Fix requires architectural changes
- ⚠️ Multiple systems affected
- → **Stop**, use Main Flow instead

### Using Main Flow when:
- ⚠️ Single file change taking hours to plan
- ⚠️ Planning overhead feels wasteful
- ⚠️ Requirements are exploratory
- → **Switch to Variant B**, iterate quickly

## Your Judgment Matters

**This matrix provides considerations, not commands.**

As the developer or architect working on this feature, you have context this matrix cannot capture:
- Your comfort level with the modules
- Team dynamics and communication needs
- Recent changes to the codebase
- Lessons learned from previous similar features
- Risk appetite for this specific feature

**Trust your judgment.** Choose the workflow that makes sense for YOUR situation.

**When in doubt?** Default to Main Flow. It provides the most guardrails and can be adapted as needed.

## Switching Workflows Mid-Stream

Workflows are not rigid contracts. Switch if circumstances change:

### From Variant C (Hotfix) to Main Flow
**After hotfix deployed:**
1. Create follow-up ticket: "Proper fix for [bug]"
2. Use Main Flow for comprehensive solution
3. Update documentation with lessons learned
4. Add regression tests

### From Variant A/B to Main Flow
**If patterns unclear or dependencies emerge:**
1. Pause implementation
2. Create documentation (if missing)
3. Generate planning file from current state
4. Continue with Main Flow process

### From Main Flow to Variant C
**If production breaks during development:**
1. Pause Main Flow work
2. Use Variant C for emergency fix
3. Resume Main Flow after emergency resolved
4. Incorporate emergency fix learnings

## Summary

**Choose wisely, adapt as needed, trust your judgment.**

The right workflow balances:
- Speed vs. Quality
- Documentation vs. Iteration
- Autonomy vs. Control
- Risk vs. Reward

Your job is to make that balance work for your feature, your team, and your timeline.

---

**Related Documentation:**
- [Main Flow](MainFlow.md) - Complete AI-driven workflow
- [Variant A: Skip Documentation](Workflows/VariantA-SkipDocumentation.md)
- [Variant B: No Planning File](Workflows/VariantB-NoPlanningFile.md)
- [Variant C: Emergency Hotfix](Workflows/VariantC-EmergencyHotfix.md)
- [Variant D: Documentation First](Workflows/VariantD-DocumentationFirst.md)

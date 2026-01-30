# Main Flow: Complete AI-Driven Development Workflow

The Main Flow provides comprehensive AI-driven development from feature requirements through implementation, validation, and pull request creation.

## Overview

This workflow maximizes AI automation while maintaining human oversight at critical decision points. It enforces documentation standards, validates implementation against requirements, and corrects drift through an approval-per-fix process.

**Use Main Flow for:**
- Most features (default workflow)
- Learning/onboarding new patterns
- Cross-team collaboration
- Establishing new module conventions
- Features requiring high quality assurance

**Characteristics:**
- Full documentation enforcement
- Iterative validation with re-review cycles
- Approval-per-fix drift correction
- Quality gates after each phase
- Human decision points at key stages

## Process Diagram

```mermaid
flowchart TB
    feature_requests>"Feature Requests<br/>(from customers)"]
    create_prd["PM: Create PRD<br/>(product-requirement-document skill)"]
    pm_review["PM: Review & Refine PRD"]

    arch_review_gate{"Pull in Architect?"}
    arch_review["Architect: Review & Refine PRD"]

    trd_gate{"Need TRD?"}
    create_trd["Architect/Dev: Create TRD<br/>(Transfer classes, facades, modules)"]

    create_planning["AI: Generate Planning File<br/>(prd-to-planning skill)"]
    doc_check{"Documentation<br/>Missing?"}
    create_docs["AI: Request Doc Creation"]
    dev_review_plan["Developer/Architect:<br/>Review & Refine Planning"]

    implement["AI: Implement<br/>(plan-integration skill)"]
    review_impl["AI: Review Implementation<br/>(review-integration skill)"]
    drift_detected{"Drift Detected?"}
    present_drift["AI: Present Drift Findings<br/>& Proposed Fixes"]
    dev_approve_fix["Developer: Approve Fixes"]
    fix_drift["AI: Fix Implementation Drift<br/>(fix-implementation-drift skill)"]

    create_pr["Developer: Create Pull Request"]
    gh_review["Team: GitHub PR Review"]
    done(["Done"])

    feature_requests --> create_prd
    create_prd --> pm_review
    pm_review --> arch_review_gate
    arch_review_gate -->|yes| arch_review
    arch_review_gate -->|no| trd_gate
    arch_review --> trd_gate

    trd_gate -->|yes| create_trd
    trd_gate -->|no| create_planning
    create_trd --> create_planning

    create_planning --> doc_check
    doc_check -->|yes| create_docs
    doc_check -->|no| dev_review_plan
    create_docs --> dev_review_plan

    dev_review_plan --> implement
    implement --> review_impl
    review_impl --> drift_detected

    drift_detected -->|yes| present_drift
    drift_detected -->|no| create_pr
    present_drift --> dev_approve_fix
    dev_approve_fix --> fix_drift
    fix_drift -->|re-validate| review_impl

    create_pr --> gh_review
    gh_review --> done

    style implement fill:#add8e6
    style review_impl fill:#add8e6
    style fix_drift fill:#add8e6
```

## Detailed Process

### Phase 1: Requirements Gathering

#### Step 1.1: PM Creates PRD
**Skill**: `product-requirement-document`

Product Manager creates a Product Requirement Document from customer feature requests.

**PRD must include:**
- Background (WHY build this)
- Goals (measurable objectives)
- User stories (WHAT users need)
- Acceptance criteria (in Gherkin Given-When-Then format)
- Non-functional requirements (performance, security, etc.)
- Success metrics
- Out of scope items
- Dependencies
- Tasks (optional, NO time estimates)

**Storage location:**
- Multi-module/cross-application: `resources/prd/[FeatureName]/[prd-filename].md`
- Single-module: `[ModulePath]/resources/prd/[prd-filename].md`

**Example invocation:**
```
"Create a PRD for email verification feature"
[AI uses product-requirement-document skill]
```

#### Step 1.2: PM Reviews and Refines PRD
Product Manager reviews the generated PRD and refines:
- Acceptance criteria are specific and measurable
- All Gherkin scenarios use proper Given-When-Then format
- Success metrics are quantifiable
- No time estimates included
- Priorities marked (MoSCoW framework)

#### Step 1.3: Architect Reviews PRD (Optional)
**Decision point**: Does this feature require architectural review?

**Pull in Architect when:**
- New modules or major refactors
- Significant architectural changes
- Complex cross-module dependencies
- Performance or scalability concerns
- Security or compliance requirements

**Architect reviews:**
- Technical feasibility
- Architectural patterns
- Module boundaries
- Integration points
- Non-functional requirements

#### Step 1.4: Create TRD (Optional)
**Decision point**: Does this feature require technical specifications?

**Create TRD when:**
- Complex Transfer object hierarchies
- New Facade/Client method contracts
- Module dependencies must be explicit
- Multiple teams collaborating
- Architectural patterns must be specified

**TRD includes:**
- Transfer object definitions with properties and types
- Facade/Client method signatures
- Module dependencies (which modules, which layers)
- Features to be used (existing Spryker features)
- Layer architecture (which logic goes in which layer)

**Storage location:**
- Same directory as PRD: `[prd-directory]/[trd-filename].trd.md`

### Phase 2: Planning

#### Step 2.1: AI Generates Planning File
**Skill**: `prd-to-planning`

AI converts PRD (and optional TRD) into detailed planning file with absolute file paths.

**Planning file includes:**
- Documentation paths used
- Documentation missing (if any)
- Quality gates from PRD
- Per user story:
  - Acceptance criteria (copied from PRD)
  - Files to create (absolute paths)
  - Files to modify (absolute paths)
  - Testing requirements
  - Commands to run

**MANDATORY documentation discovery:**
The prd-to-planning skill MUST:
1. Identify all modules from PRD
2. Search for module documentation (core and project level)
3. Search for layer-specific documentation (all 6 layers)
4. Read found documentation and extract patterns
5. Ask user to create missing documentation (or note as missing)

**Example invocation:**
```
"Create planning file from /path/to/EmailVerification.prd.md"
[AI uses prd-to-planning skill]
[AI searches for Customer, Mail, CustomersRestApi module docs]
[AI finds Customer/Zed docs, reads patterns]
[AI: "No documentation found for Mail module. Should I create documentation before generating the planning file?"]
```

#### Step 2.2: Documentation Check
**Decision point**: Is documentation missing?

**If YES**:
- AI prompts user: "No documentation found for [ModuleName]. Should I create documentation before generating the planning file?"
- User decides: Create docs now OR proceed without docs (note as missing)

**If user chooses to create docs**:
- Use `module-documentation` skill for module-level docs
- Use `feature-documentation` skill for feature-level docs
- AI reads newly created docs and applies patterns to planning file

**If user chooses to proceed without docs**:
- Planning file notes which documentation is missing
- Planning file includes note: "Documentation should be created for future maintainability"

#### Step 2.3: Developer/Architect Reviews Planning
Developer and/or Architect review the planning file:

**Check:**
- All acceptance criteria mapped to files
- File paths are absolute and correct
- Module locations verified (core vs project level)
- Layer architecture correct (business logic in Business/, not Facade)
- Test files cover all acceptance criteria
- Quality gates appropriate
- Dependencies captured

**Refine:**
- Add missing files
- Correct file paths
- Adjust layer assignments
- Add integration points
- Clarify ambiguous specifications

### Phase 3: Implementation

#### Step 3.1: AI Implements Planning File
**Skill**: `plan-integration` *(doesn't exist yet - see specification)*

AI executes planning file autonomously, implementing each user story.

**Process:**
1. Load planning file and extract metadata
2. For each user story:
   - Read acceptance criteria, files to create/modify, tests
   - Implement files following documentation patterns
   - Create tests per acceptance criteria
   - Run quality gates (tests, static analysis, linters)
   - Fix quality gate failures (up to 3 attempts)
   - Mark user story complete when quality gates pass
3. Provide progress updates after each story

**Quality gates** (from planning file):
```bash
docker/sdk testing codecept run -c codeception.yml
docker/sdk cli vendor/bin/phpstan analyze
```

**Example execution:**
```
AI: "Loaded planning file. Found 5 user stories with quality gates.
     Starting implementation...

     [US-001] Add email_verified column to customer table
     ✓ Modified spy_customer.schema.xml
     ✓ Modified customer.transfer.xml
     ✓ Created CustomerPersistenceTest.php
     ✓ Quality gates passed

     Completed 1/5 stories. Proceeding to US-002..."
```

**If quality gates fail after 3 attempts:**
- AI reports failures to developer
- Developer provides guidance
- AI continues or escalates

#### Step 3.2: AI Reviews Implementation
**Skill**: `review-integration` *(doesn't exist yet - see specification)*

AI validates implementation against PRD, TRD, and planning file to detect drift.

**Validation checks:**
1. **Structural**: All planned files exist, all modifications made, tests created
2. **Acceptance criteria**: Each Gherkin scenario has corresponding test
3. **Technical requirements**: Transfer objects, Facade methods match TRD
4. **Patterns**: Documentation patterns followed, naming conventions correct
5. **Quality gates**: All tests pass, static analysis clean

**Drift severity:**
- **Critical**: Acceptance criteria not met, feature broken
- **High**: Technical requirements violated, architectural issues
- **Medium**: Pattern violations, maintainability concerns
- **Low**: Style issues, minor deviations

**Output:**
- No drift: Success message with validation summary
- Drift detected: Detailed drift report with severity, references, proposed fixes

#### Step 3.3: Drift Detection Decision
**Decision point**: Was drift detected?

**If NO drift**:
- Proceed to Pull Request phase

**If drift detected**:
- Proceed to drift correction phase

### Phase 4: Drift Correction (If Needed)

#### Step 4.1: AI Presents Drift Findings
AI presents each drift item to developer, one at a time, sorted by severity (Critical → High → Medium → Low).

**Presentation format:**
```markdown
## Drift Item [C-001] (Critical)

**Issue:** Missing acceptance criteria implementation

**Reference:**
- PRD: /path/to/EmailVerification.prd.md, User Story 2, Scenario "Select currency from cart page"

**Problem:**
No test found for currency selection persistence.

**Affected Files:**
- Missing: /path/to/tests/CurrencySelectionTest.php

**Proposed Fix:**
Create test file with testGivenUserSelectsEurOnCartWhenNavigatingToCheckoutThenEurPersists()

**Approve this fix? (approve/alternative/skip/clarify)**
```

#### Step 4.2: Developer Approves Fixes
**Decision point**: Developer decides for each drift item.

**Options:**
1. **Approve**: Apply proposed fix exactly as presented
2. **Alternative**: Provide different fix approach, AI implements it
3. **Skip**: Don't fix this drift (note reason for audit trail)
4. **Clarify**: Ask questions before deciding

**Example interactions:**
```
Developer: "approve"
AI: ✓ Applied fix, tests passed, moving to next drift item

Developer: "alternative - Add test to existing CheckoutTest.php instead"
AI: ✓ Applied alternative fix, tests passed, moving to next drift item

Developer: "skip - Covered by integration tests"
AI: Noted, moving to next drift item

Developer: "clarify - Where are existing tests?"
AI: [Provides context, waits for decision]
```

#### Step 4.3: AI Fixes Implementation Drift
**Skill**: `fix-implementation-drift` *(doesn't exist yet - see specification)*

For each approved fix:
1. Apply changes to specified files
2. Follow coding standards (CLAUDE.md)
3. Validate fix (run tests, check no new issues)
4. Report if fix creates problems
5. Mark drift item as fixed

**After all drift items addressed:**
- Re-run review-integration skill
- Check if fixes resolved drift or created new drift
- Repeat until clean OR escalate if drift persists after max iterations (default: 3)

**Escalation:**
If drift persists after 3 re-review cycles, provide escalation report:
- Fixed drift items (with summary)
- Skipped drift items (with reasons)
- Persistent drift items (with fix attempt history)
- Recommendation for manual intervention

### Phase 5: Pull Request

#### Step 5.1: Developer Creates Pull Request
Developer creates GitHub Pull Request.

**PR should include:**
- Title: Short description (under 70 characters)
- Summary: 1-3 bullet points of what changed
- Test plan: Checklist of how to test
- Links: PRD, planning file, TRD (if exists)

**Example:**
```bash
gh pr create --title "Add email verification for customer registration" --body "$(cat <<'EOF'
## Summary
- Added email_verified column to customer table
- Implemented email verification token generation and validation
- Created REST API endpoints for email verification

## Test plan
- [ ] Register new customer, verify email sent
- [ ] Click verification link, verify customer marked as verified
- [ ] Attempt to verify with invalid token, verify error returned

## References
- PRD: resources/prd/EmailVerification/email-verification.prd.md
- Planning: resources/plan/EmailVerification-plan.md
- TRD: resources/prd/EmailVerification/email-verification.trd.md
EOF
)"
```

#### Step 5.2: Team Reviews PR on GitHub
Team conducts code review on GitHub.

**Review focus:**
- Code quality and standards
- Test coverage
- Documentation completeness
- Potential bugs or edge cases
- Performance implications

**If review feedback**:
Use `check-review` skill to handle review comments with proper validation workflow.

#### Step 5.3: Merge and Done
After approval, merge PR and mark feature complete.

## Human Decision Points

Throughout Main Flow, humans make key decisions:

| Phase | Decision Point | Who Decides |
|-------|---------------|-------------|
| Requirements | Pull in Architect? | PM |
| Requirements | Create TRD? | Architect/Developer |
| Planning | Create missing docs? | Developer |
| Planning | Planning file correct? | Developer/Architect |
| Drift Correction | Approve/alternative/skip fix? | Developer |
| PR | Approve merge? | Team |

**AI autonomous zones** (blue boxes in diagram):
- Planning file generation (with doc discovery)
- Implementation execution
- Implementation validation
- Drift fix application (after approval)

## Quality Gates

Quality gates run at key checkpoints:

**After each user story implementation:**
```bash
docker/sdk testing codecept run -c codeception.yml
docker/sdk cli vendor/bin/phpstan analyze
```

**After implementation phase:**
- Full test suite
- Static analysis
- Code style checks

**After drift correction:**
- Re-validate against PRD/TRD/planning
- Run quality gates again
- Verify no new drift introduced

## Success Criteria

Main Flow is complete when:
- ✅ All user stories implemented
- ✅ All acceptance criteria have corresponding tests
- ✅ All tests pass
- ✅ No implementation drift detected
- ✅ Quality gates pass
- ✅ PR created and approved
- ✅ Code merged to main branch

## Common Issues and Solutions

### Issue: Documentation missing for multiple modules
**Solution**: Batch create documentation using module-documentation skill, then generate planning file.

### Issue: Planning file paths incorrect
**Solution**: Developer reviews and corrects paths in planning file before implementation phase.

### Issue: Quality gates fail repeatedly
**Solution**: After 3 attempts, escalate to developer for manual investigation.

### Issue: Drift persists after multiple fix cycles
**Solution**: Escalation report generated, manual intervention required.

### Issue: TRD conflicts with PRD
**Solution**: Architect and PM align on requirements before planning phase.

### Issue: Implementation creates new drift during fix
**Solution**: Re-review catches new drift, iterative correction continues.

## Integration with Existing Skills

Main Flow leverages these existing skills:

- **product-requirement-document**: PRD creation (Step 1.1)
- **prd-to-planning**: Planning file generation (Step 2.1)
- **module-documentation**: Documentation creation (Step 2.2)
- **feature-documentation**: Documentation creation (Step 2.2)
- **check-review**: PR review handling (Step 5.2)

Main Flow requires these NEW skills:

- **plan-integration**: Implementation execution (Step 3.1) - [Specification](Skills/plan-integration.md)
- **review-integration**: Implementation validation (Step 3.2) - [Specification](Skills/review-integration.md)
- **fix-implementation-drift**: Drift correction (Step 4.3) - [Specification](Skills/fix-implementation-drift.md)

## When NOT to Use Main Flow

Consider workflow variants when:

- **Module docs exist and current** → Use Variant A (Skip Documentation)
- **Small change (1-2 stories)** → Use Variant B (No Planning File)
- **Production emergency** → Use Variant C (Emergency Hotfix)
- **New module or major refactor** → Use Variant D (Documentation First)

See [Decision Matrix](DecisionMatrix.md) for detailed guidance.

---

**Related Documentation:**
- [Decision Matrix](DecisionMatrix.md) - Choosing the right workflow
- [Variant A: Skip Documentation](Workflows/VariantA-SkipDocumentation.md)
- [Variant B: No Planning File](Workflows/VariantB-NoPlanningFile.md)
- [Variant C: Emergency Hotfix](Workflows/VariantC-EmergencyHotfix.md)
- [Variant D: Documentation First](Workflows/VariantD-DocumentationFirst.md)

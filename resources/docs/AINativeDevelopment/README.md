# AI-Supported Development Workflows

This documentation outlines AI-driven development workflows for Spryker projects, from feature requirements through implementation and review.

## Quick Start

**Choose your workflow:**

| Workflow | Best For | Speed | Documentation | When to Use |
|----------|----------|-------|---------------|-------------|
| [**Main Flow**](MainFlow.md) | Most features | Standard | Full | Learning patterns, cross-team collaboration, establishing conventions |
| [**Variant A: Skip Documentation**](Workflows/VariantA-SkipDocumentation.md) | Established modules | Fast | Skip checks | Module docs exist, team familiar with patterns |
| [**Variant B: No Planning File**](Workflows/VariantB-NoPlanningFile.md) | Small changes | Interactive | Optional | 1-2 stories, prototype work, prefer step-by-step |
| [**Variant C: Emergency Hotfix**](Workflows/VariantC-EmergencyHotfix.md) | Production bugs | Fastest | Minimal | Customer impact NOW, clear root cause |
| [**Variant D: Documentation First**](Workflows/VariantD-DocumentationFirst.md) | New modules | Slow start, fast implementation | Create first | New module, major refactor, outdated docs |

**Not sure which to use?** See the [Decision Matrix](DecisionMatrix.md).

## Current Status

**✅ Available Now:**
- Product Requirement Document creation (product-requirement-document skill)
- PRD to Planning File conversion (prd-to-planning skill)
- Module documentation generation (module-documentation skill)
- Feature documentation creation (feature-documentation skill)
- PR review comment handling (check-review skill)

**🚧 In Development:**
- plan-integration skill (autonomous implementation from planning files)
- review-integration skill (drift detection between implementation and plan)
- fix-implementation-drift skill (automated drift corrections)

**Current Workaround:**

Until the implementation skills are available, developers should:
1. Create PRD using product-requirement-document skill
2. Generate planning file using prd-to-planning skill
3. **Manually implement** following the planning file as a guide
4. Use check-review skill for PR reviews

The planning file serves as a detailed implementation guide that developers can follow manually.

## Overview

All workflows follow this general pattern:

```
Requirements → Planning → Implementation → Review → Pull Request
```

The **Main Flow** provides the complete AI-driven process with quality gates and human oversight at key decision points. The **Variants** modify this flow for specific scenarios.

## Main Flow Summary

1. **PM creates PRD** using product-requirement-document skill
2. **PM reviews and refines** PRD
3. **Architect reviews** (optional) and refines PRD
4. **Architect/Developer creates TRD** (optional) with technical requirements
5. **AI generates planning file** from PRD/TRD using prd-to-planning skill
6. **AI checks documentation**, asks to create if missing
7. **Developer/Architect reviews** and refines planning file
8. **AI implements** using plan-integration skill (doesn't exist yet)
9. **AI reviews implementation** using review-integration skill (doesn't exist yet)
10. **If drift detected**, AI presents findings and proposed fixes
11. **Developer approves fixes**, AI corrects drift using fix-implementation-drift skill (doesn't exist yet)
12. **Developer creates Pull Request** on GitHub
13. **Team reviews PR** on GitHub

[See full Main Flow documentation →](MainFlow.md)

## Workflow Variants

### Variant A: Skip Documentation
**Fast-track when documentation already exists**

Skips documentation discovery and creation steps. AI infers patterns from codebase exploration instead of reading established documentation.

- **Use when**: Module docs current, team familiar with patterns
- **Speed gain**: 20-40% faster planning phase
- **Risk**: May miss documented conventions

[Full documentation →](Workflows/VariantA-SkipDocumentation.md)

### Variant B: No Planning File
**Step-by-step implementation without upfront planning**

Skips planning file creation. AI or developer implements one user story at a time with review after each, starting from public API down to business logic.

- **Use when**: Small changes (1-2 stories), prototype work
- **Speed gain**: Faster start, slower overall
- **Risk**: May miss cross-story dependencies

[Full documentation →](Workflows/VariantB-NoPlanningFile.md)

### Variant C: Emergency Hotfix
**Streamlined process for production bugs**

Minimal PRD, single-file planning, expedited review. Mandatory follow-up ticket for proper fix via Main Flow.

- **Use when**: Production bug affecting customers NOW
- **Speed gain**: 60-80% faster than Main Flow
- **Risk**: Technical debt, may not address root cause

[Full documentation →](Workflows/VariantC-EmergencyHotfix.md)

### Variant D: Documentation First
**Establish patterns before requirements**

Create or update module documentation BEFORE PRD creation. Used for new modules or major refactors where patterns must be established first.

- **Use when**: New module, major refactor, outdated docs
- **Speed gain**: Slower start, faster implementation
- **Benefit**: Pattern consistency, knowledge transfer

[Full documentation →](Workflows/VariantD-DocumentationFirst.md)

## Quick Decision Guide

**Choose Main Flow if:**
- ✅ Feature touches 3+ modules
- ✅ Multiple application layers involved (Zed + Yves + Glue)
- ✅ Database schema changes required
- ✅ Team unfamiliar with module patterns
- ✅ Establishing conventions for new team members

**Choose Variant A (Skip Docs) if:**
- ✅ Module docs are current and team is familiar with patterns
- ✅ Single module change with well-established patterns
- ✅ Time-critical but not production emergency

**Choose Variant B (No Planning) if:**
- ✅ 1-2 user stories only
- ✅ Prototyping or experimentation phase
- ✅ Prefer step-by-step over upfront planning

**Choose Variant C (Hotfix) if:**
- ✅ Production bug affecting customers NOW
- ✅ Clear root cause identified
- ⚠️ MUST follow up with proper fix via Main Flow

**Choose Variant D (Documentation First) if:**
- ✅ New module being created
- ✅ Major refactor changing established patterns
- ✅ Module documentation outdated or missing

## Decision Matrix

Not sure which workflow to use? The [Decision Matrix](DecisionMatrix.md) provides feature-based criteria to inform your choice:

- Modules affected
- Application layers involved
- Database schema changes
- API changes
- Transfer objects
- Dependencies
- Business logic complexity

**Final decision is yours**: The matrix provides considerations, but developer/architect judgment determines the right workflow.

## New Skills Required

Three new skills must be implemented to support these workflows:

| Skill | Purpose | Status |
|-------|---------|--------|
| [**plan-integration**](Skills/plan-integration.md) | Execute planning files autonomously with quality gates | 📋 Specification only |
| [**review-integration**](Skills/review-integration.md) | Validate implementation against PRD/TRD/planning | 📋 Specification only |
| [**fix-implementation-drift**](Skills/fix-implementation-drift.md) | Correct detected implementation drift with approval | 📋 Specification only |

## Existing Skills Used

These workflows integrate with existing skills:

- **product-requirement-document**: Create PRDs from feature requests
- **prd-to-planning**: Convert PRDs to planning files with documentation discovery
- **module-documentation**: Document Spryker module layers
- **feature-documentation**: Document Spryker features
- **check-review**: Handle PR review comments

## Role-Based Guidance

### Product Managers
- Start with **product-requirement-document** skill for all features
- Use Main Flow for most features
- Consider Variant C for production hotfixes only
- Always include acceptance criteria in Gherkin format

### Architects
- Review PRDs before planning phase
- Create TRDs for complex features (Transfer objects, module dependencies)
- Use Variant D when establishing new modules or refactoring
- Review planning files for architectural consistency

### Developers
- Use [Decision Matrix](DecisionMatrix.md) to choose workflow
- Default to Main Flow when unsure
- Use Variant A when confident in module patterns
- Use Variant B for quick prototypes or small changes
- Use Variant C only for true emergencies (customer impact NOW)
- Always create follow-up tickets after Variant C hotfixes

## Role Involvement by Phase

This table shows when each role should be involved in the Main Flow:

| Phase | PM | Architect | Developer | Actions |
|-------|-----|-----------|-----------|---------|
| **1. Requirements** | ✅ Lead | Review | - | PM creates PRD using product-requirement-document skill, Architect reviews technical feasibility |
| **2. Technical Design** | Review | ✅ Lead | Review | Architect creates TRD if needed (complex features, new patterns), PM/Developer review |
| **3. Planning** | - | Review | ✅ Lead | Developer generates planning file using prd-to-planning skill, Architect reviews |
| **4. Documentation Check** | - | Approve | ✅ Lead | Developer/AI checks for module docs, asks to create if missing, Architect approves |
| **5. Implementation** | - | - | ✅ Lead | Developer implements (manually until plan-integration skill available) |
| **6. Self-Review** | - | - | ✅ Lead | Developer verifies against planning file and quality gates |
| **7. Pull Request** | - | - | ✅ Lead | Developer creates PR with description linking to PRD |
| **8. Code Review** | Approve | Approve | ✅ Lead | All review, Developer addresses feedback using check-review skill |
| **9. Merge** | - | - | ✅ Lead | Developer merges after all approvals |

**Key:**
- **Lead**: Primary responsibility and decision-making authority
- **Review**: Provide input, raise concerns, approve/request changes
- **Approve**: Final sign-off required before proceeding
- **-**: Not typically involved in this phase

## Troubleshooting

### Common Failure Scenarios

**Problem: AI generates incorrect planning file**
- **Cause**: Missing or outdated module documentation
- **Solution**: Use prd-to-planning skill with documentation discovery. Create docs before planning if prompted.
- **Prevention**: Keep module documentation up to date, use Variant D for new modules

**Problem: Documentation discovery fails**
- **Cause**: Documentation not in expected locations, incorrect module names
- **Solution**: Verify module exists at `src/{Org}/{Module}/resources/docs/`, check for typos in module names
- **Prevention**: Follow Spryker naming conventions, use module-documentation skill to create docs in correct location

**Problem: Quality gates fail after implementation**
- **Cause**: Implementation doesn't follow architectural rules, missing tests, code style issues
- **Solution**: Run quality gates incrementally (after each user story), use check-review skill to address failures
- **Prevention**: Set up IDE with architecture rules, run phpstan/codeception locally before commit

**Problem: Implementation drift (code doesn't match planning file)**
- **Cause**: Developer deviated from plan, plan was ambiguous, requirements changed
- **Solution**: Review drift with architect/PM, update planning file if requirements changed, refactor if deviation was mistake
- **Prevention**: Stick to planning file, ask for clarification if plan is ambiguous, update plan before deviating

**Problem: Cannot decide which workflow to use**
- **Cause**: Feature complexity unclear, unfamiliar with decision criteria
- **Solution**: Use Quick Decision Guide above, consult Decision Matrix, default to Main Flow when uncertain
- **Prevention**: Discuss with architect during PRD review, err on side of more structure (Main Flow)

**Problem: Skills referenced in workflow don't exist**
- **Cause**: plan-integration, review-integration, fix-implementation-drift not yet implemented
- **Solution**: Follow "Current Workaround" section above - generate planning file, implement manually, verify manually
- **Prevention**: This is expected for now - automated implementation coming in future iterations

## Directory Structure

```
resources/docs/AINativeDevelopment/
├── README.md                              ← You are here
├── MainFlow.md                            ← Complete workflow
├── DecisionMatrix.md                      ← Choosing the right workflow
├── Workflows/
│   ├── VariantA-SkipDocumentation.md
│   ├── VariantB-NoPlanningFile.md
│   ├── VariantC-EmergencyHotfix.md
│   └── VariantD-DocumentationFirst.md
└── Skills/
    ├── plan-integration.md
    ├── review-integration.md
    └── fix-implementation-drift.md
```

## Getting Started

1. **Understand your feature**: What modules? What layers? What complexity?
2. **Check the Decision Matrix**: Review feature-based criteria
3. **Choose your workflow**: Main Flow or one of the variants
4. **Follow the workflow**: Each document provides step-by-step process with diagrams
5. **Adapt as needed**: Switch workflows mid-stream if circumstances change

## Questions or Feedback

- Workflow unclear? Check the specific variant documentation for detailed steps
- Skills missing? See Skills/ directory for implementation specifications
- Pattern inconsistency? Use Variant D to establish documentation first
- Production emergency? Use Variant C but create follow-up ticket

---

**Last Updated**: 2026-01-27

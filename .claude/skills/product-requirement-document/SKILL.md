---
name: product-requirement-document
description: Use when creating PRDs for features, before implementation planning, or when user requests spec/requirements document that will be used by AI agents for task generation
---

# Product Requirement Document (PRD) Creation

## Overview

A PRD defines WHAT to build and WHY, not HOW or HOW LONG. PRDs must be AI-parseable so another agent can extract tasks, priorities, and dependencies.

**Core principle:** Clear requirements enable autonomous task generation. Structure for machines first, humans second.

**CRITICAL WORKFLOW PRINCIPLE:** This is an INTERACTIVE, ITERATIVE process. You MUST NOT write a complete PRD in one pass. Instead:
- Gather requirements through questions
- Present sections for review at checkpoints
- Create user stories ONE AT A TIME
- Present acceptance criteria ONE BY ONE
- Get user approval before proceeding to next phase

The user guides the PRD creation through multiple decision points, ensuring alignment at each step.

## When to Use

Use this skill when:
- User requests PRD, spec, or requirements document
- Planning new feature before implementation
- Feature will be broken into tasks by another AI
- Need to align stakeholders on scope and goals
- User wants to be involved in defining requirements iteratively

**This is an interactive skill:** Expect multiple rounds of questions, reviews, and refinements. Budget time for user involvement at each phase.

Do NOT use for:
- Implementation plans (use planning skill)
- Technical design documents
- API documentation
- Project timelines
- Quick, informal requirement gathering

## Quick Reference

| Section | Purpose | Required | Interactive Checkpoint |
|---------|---------|----------|----------------------|
| Background | WHY this feature exists | Yes | ✅ After drafting |
| Goals | Measurable objectives | Yes | ✅ After drafting |
| User Stories | WHAT users need | Yes | ✅ Each story individually |
| Acceptance Criteria | HOW we know it's done | Yes | ✅ Each criterion individually |
| Non-functional Requirements | Performance, security, etc. | Yes | ✅ After drafting |
| Success Metrics | HOW we measure success | Yes | Quick confirmation |
| Out of Scope | What we're NOT building | Recommended | Quick confirmation |
| Dependencies | What must happen first | If applicable | Quick confirmation |
| Quality Gates | Commands that must pass | Yes | Quick confirmation |
| Tasks | High-level implementation steps | Optional | Ask if needed |

**Key:** ✅ = Full interactive review required before proceeding

## Core Workflow (9 Phases)

### Phase 1: Initial Requirements Gathering 🔄 INTERACTIVE
Use `AskUserQuestion` to gather:
- What problem/opportunity does this address?
- Additional context (constraints, market, data)?
- Preliminary goals and success criteria?

### Phase 2: Draft Background & Goals 🔄 INTERACTIVE
- Write Background (WHY this exists)
- Write Goals (3-5 measurable objectives)
- **CHECKPOINT:** Present draft, get user approval

### Phase 3: Create User Stories 🔄 INTERACTIVE
- Create ONE user story at a time
- Format: "As a [user type], I want [action], so that [benefit]"
- **CHECKPOINT:** Get approval for EACH story before proceeding

### Phase 4: Add Acceptance Criteria 🔄 INTERACTIVE
- For each user story, add 2-4 acceptance criteria
- **MUST use Gherkin format** (see [gherkin-guide.md](gherkin-guide.md))
- **CHECKPOINT:** Get approval for EACH criterion

### Phase 5: Add Non-functional Requirements 🔄 INTERACTIVE
- Performance, security, reliability, scalability
- Must be quantified and measurable
- **CHECKPOINT:** Present all NFRs, get approval

### Phase 6: Define Success Metrics
- How will we measure if this succeeded?
- Include measurement tools
- Quick user confirmation

### Phase 7: Clarify Scope
- Out of Scope section (what we're NOT building)
- Dependencies (internal/external)
- Quick user confirmation

### Phase 8: Add Quality Gates
- Specific commands that must pass
- Testing requirements
- Quick user confirmation

### Phase 9: Final Review & Save 🔄 INTERACTIVE
- Present complete PRD
- **CHECKPOINT:** Get final approval
- Save to specified location

**For detailed phase-by-phase instructions, see [workflow.md](workflow.md)**

## Critical Requirements

### 1. Gherkin Format for Acceptance Criteria

**ALL acceptance criteria MUST use Gherkin syntax.**

See [gherkin-guide.md](gherkin-guide.md) for complete formatting rules and examples.

Quick example:
```markdown
Scenario: Select currency from cart page
  Given I am on the cart page with items in USD
  When I select EUR from the currency dropdown
  Then all prices update to EUR within 500 milliseconds
  And the page does not reload
```

**Gherkin Validation Checklist**

Before approving any acceptance criterion, verify:
- [ ] Starts with "Scenario:" keyword
- [ ] Uses Given/When/Then/And keywords correctly
- [ ] Maximum 4 steps per scenario
- [ ] No vague language ("fast", "good", "well", "better")
- [ ] All outcomes are quantified (numbers, times, percentages)
- [ ] Tests exactly ONE behavior per scenario
- [ ] After each line we have two whitespaces to have a line break of the lines in the Markdown file

### 2. Interactive Checkpoints

**You MUST get user approval at these points:**
- After Background & Goals draft
- After EACH user story
- After EACH acceptance criterion
- After non-functional requirements
- Before saving final PRD

**Never batch-create multiple stories or criteria without approval.**

### 3. Quantified Outcomes

NO vague language allowed:
- ❌ "Fast performance" → ✅ "Loads in <2 seconds"
- ❌ "Good experience" → ✅ "90% satisfaction score"
- ❌ "Works well" → ✅ "Handles 1000 req/sec"

### 4. Quality Gates

Every PRD MUST include specific commands that must pass:
```bash
docker/sdk cli vendor/bin/phpstan analyze
docker/sdk testing codecept run -c codeception.yml
```

## Using AskUserQuestion Tool

Throughout this workflow, use `AskUserQuestion` at each checkpoint.

**Structure:**
```json
{
  "questions": [
    {
      "question": "Does this user story accurately capture your scenario?",
      "header": "Story Review",
      "options": [
        {
          "label": "Approve",
          "description": "Story is accurate, proceed to acceptance criteria"
        },
        {
          "label": "Modify",
          "description": "Needs adjustments to user type, action, or benefit"
        }
      ],
      "multiSelect": false
    }
  ]
}
```

**Guidelines:**
- Use `multiSelect: false` when user should pick ONE option
- Use `multiSelect: true` when user can select MULTIPLE options
- Keep label short (2-4 words), description explains consequences
- Always wait for user response before proceeding

## PRD Template

Use the template at `template.md` in this skill directory.

## Storage Location

PRDs can be stored in two locations:

### Location 1: Global features
```
resources/plan/PRD/Features/{FeatureName}/{feature-name}.prd.md
```

### Location 2: Module-specific
```
src/{OrganizationName}/{Module}/resources/plan/PRD/{feature-name}.prd.md
```

**Always ask user where to save the PRD at the end of Phase 9.**

## Priority Framework (MoSCoW)

Use MoSCoW to prioritize user stories:
- **Must Have**: Critical for launch, feature unusable without
- **Should Have**: Important but feature works without
- **Could Have**: Nice to have, low priority
- **Won't Have**: Explicitly out of scope

## Red Flags - STOP and Revise

If you're thinking any of these thoughts, STOP:

- "I'll write the whole PRD and show the user" → NO. Interactive checkpoints required.
- "This acceptance criterion is obvious" → NO. Use Gherkin format with quantified outcomes.
- "Goals are clear enough" → NO. Every goal needs measurable KPI.
- "I'll skip the quality gates" → NO. They're mandatory.
- "Let me include implementation details" → NO. PRDs define WHAT and WHY, not HOW.
- "One big user story covers it all" → NO. Break into focused user stories.
- "I can batch these questions" → NO. Ask incrementally, get approval at checkpoints.

## Common Mistakes

See [examples.md](examples.md) for detailed anti-patterns and a complete example PRD.

Quick reference:
- Writing complete PRD in one pass (skip user validation)
- Vague acceptance criteria (not testable/measurable)
- Missing quality gates (no clear definition of done)
- Goals without metrics (can't measure success)
- No out-of-scope section (invites scope creep)
- Technical jargon in user stories (not user-centric)
- Skipping Background section (no WHY context)

## Interactive Workflow Checklist

Before considering the PRD complete, verify:

**Phase Completion Validation:**
- [ ] Phase 1: Gathered initial requirements through AskUserQuestion
- [ ] Phase 2: Background & Goals approved by user
- [ ] Phase 3: Each user story approved individually before proceeding
- [ ] Phase 4: Each acceptance criterion approved individually before proceeding
- [ ] Phase 5: Non-functional requirements approved
- [ ] Phase 6: Success metrics confirmed
- [ ] Phase 7: Scope (out of scope & dependencies) confirmed
- [ ] Phase 8: Final PRD approved before saving

**Content Validation:**
- [ ] Used AskUserQuestion at each interactive checkpoint (✅ in Quick Reference table)
- [ ] All acceptance criteria use Gherkin format
- [ ] All acceptance criteria pass Gherkin Validation Checklist
- [ ] All outcomes are quantified (no vague language)
- [ ] Success metrics include measurement tools
- [ ] Out of Scope section present
- [ ] Dependencies listed if applicable
- [ ] Storage location confirmed with user

## Supporting Files

- **[workflow.md](workflow.md)** - Detailed phase-by-phase interactive workflow
- **[gherkin-guide.md](gherkin-guide.md)** - Complete Gherkin format rules and examples
- **[examples.md](examples.md)** - Full PRD example and common mistakes
- **[template.md](template.md)** - PRD template structure

## Summary

PRD creation is INTERACTIVE, not autonomous. Your job is to:
1. Ask questions to understand requirements
2. Draft sections incrementally
3. Present each section for approval
4. Iterate based on feedback
5. Never proceed without explicit user approval

The goal is alignment, not speed. A well-crafted PRD with user buy-in leads to successful implementation. A rushed PRD leads to wasted development effort.

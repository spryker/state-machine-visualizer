# PRD Creation: Detailed Interactive Workflow

This document provides the detailed phase-by-phase breakdown of the interactive PRD creation process.

**See [SKILL.md](SKILL.md) for overview and when to use this skill.**

---
## Interactive Workflow

**CRITICAL:** This is an INTERACTIVE process. You MUST involve the user at each checkpoint before proceeding. Never write a complete PRD in one go.

### Phase 1: Initial Requirements Gathering 🔄 INTERACTIVE

**Step 1.1: Feature Description**

Use `AskUserQuestion` to gather initial context:

```
Question 1: "What problem or opportunity does this feature address?"
- Ask for current pain points
- Business impact (revenue, costs, satisfaction)
- User needs being addressed

Question 2: "Is there additional context I should know?"
- Technical constraints
- Market/competitive context
- User research or data
- Regulatory requirements

Question 3: "What are your preliminary goals for this feature?"
- What measurable outcomes define success?
- What metrics will improve?
- What user behavior should change?
```

**Example AskUserQuestion:**
```json
{
  "questions": [
    {
      "question": "What problem or opportunity does this feature address?",
      "header": "Feature Need",
      "options": [
        {
          "label": "Solving user pain point",
          "description": "Users are struggling with current functionality or lack of feature"
        },
        {
          "label": "Business opportunity",
          "description": "Revenue growth, cost reduction, or competitive advantage"
        },
        {
          "label": "Technical debt or improvement",
          "description": "Improving existing systems, performance, or maintainability"
        }
      ],
      "multiSelect": false
    }
  ]
}
```

After gathering, ask user to describe the problem in their own words (freeform text).

### Phase 2: Draft Background & Goals 🔄 INTERACTIVE

**Step 2.1: Write Draft**

Based on Phase 1 answers, draft:
- Background section (WHY this exists)
- Goals section (3-5 measurable objectives)

**Step 2.2: Present for Review**

Present the draft to user and ask:

```
"Here's the Background and Goals I've drafted based on your input:

## Background
[Your draft]

## Goals
[Your draft]

Does this accurately capture the WHY and the measurable objectives?"
```

Use `AskUserQuestion`:
```json
{
  "questions": [
    {
      "question": "Does the Background and Goals section accurately capture your intent?",
      "header": "Review",
      "options": [
        {
          "label": "Approve - looks good",
          "description": "Background and goals accurately reflect the feature need"
        },
        {
          "label": "Needs refinement",
          "description": "Some parts need adjustment or clarification"
        },
        {
          "label": "Add more context",
          "description": "Missing important background information or goals"
        }
      ],
      "multiSelect": false
    }
  ]
}
```

**Step 2.3: Iterate if Needed**

If user requests changes:
- Ask what needs adjustment
- Revise the sections
- Present again for approval
- Repeat until approved

**CHECKPOINT:** Do not proceed to Phase 3 until Background & Goals are approved.

### Phase 3: User Stories - Iterative Creation 🔄 INTERACTIVE

**CRITICAL:** Create user stories ONE AT A TIME, not all at once.

**Step 3.1: Identify Story Count**

Ask user: "Based on the goals, I estimate we need [X] user stories. Does this sound right, or do you have specific scenarios in mind?"

**Step 3.2: For Each User Story (Iterative Loop)**

Repeat this process for each story:

**a) Ask user to describe scenario:**
```
"Let's work on User Story #[N]. Please describe:
- Who is the user? (role/persona)
- What do they want to do?
- Why do they want to do it? (benefit/goal)"
```

**b) Draft the story:**
Write the story in proper format:
```markdown
### User Story [N]: [Title]

**As a** [user type]
**I want to** [action]
**So that** [benefit]
```

**c) Present to user:**
Show the drafted story and ask:

```json
{
  "questions": [
    {
      "question": "Does this user story accurately capture the scenario you described?",
      "header": "Story Review",
      "options": [
        {
          "label": "Approve - move to acceptance criteria",
          "description": "Story is accurate, ready to define how we'll test it"
        },
        {
          "label": "Modify the story",
          "description": "Needs adjustments to user type, action, or benefit"
        },
        {
          "label": "Discard and try different angle",
          "description": "This doesn't capture what I meant, let's reframe it"
        }
      ],
      "multiSelect": false
    }
  ]
}
```

**d) If approved, move to Phase 4 for that story. If modified, revise and present again.**

**e) After completing acceptance criteria (Phase 4), ask:**

```json
{
  "questions": [
    {
      "question": "Do we need another user story?",
      "header": "More Stories",
      "options": [
        {
          "label": "Add another story",
          "description": "There's another user scenario we need to capture"
        },
        {
          "label": "Done with user stories",
          "description": "All key scenarios are covered"
        }
      ],
      "multiSelect": false
    }
  ]
}
```

**CHECKPOINT:** Do not proceed to Phase 5 until all user stories are complete with acceptance criteria.

### Phase 4: Acceptance Criteria - Per Story Iteration 🔄 INTERACTIVE

**CRITICAL:** For the approved user story from Phase 3, create acceptance criteria ONE SCENARIO AT A TIME.

**Step 4.1: Draft Initial Scenarios**

Based on the user story, draft 2-3 Gherkin scenarios that test different aspects.

**Step 4.2: Present Each Scenario Individually**

For each scenario:

**a) Show the scenario:**
```markdown
Scenario: [Scenario name]
  Given [precondition]
  When [action]
  Then [outcome]
  And [additional outcome if needed]
```

**b) Ask for approval:**

```json
{
  "questions": [
    {
      "question": "Does this acceptance criterion correctly validate the user story?",
      "header": "Criterion Review",
      "options": [
        {
          "label": "Approve this criterion",
          "description": "This scenario accurately tests the expected behavior"
        },
        {
          "label": "Modify this criterion",
          "description": "Needs adjustments to Given/When/Then statements"
        },
        {
          "label": "Delete this criterion",
          "description": "This scenario isn't relevant or is redundant"
        }
      ],
      "multiSelect": false
    }
  ]
}
```

**c) After all initial scenarios reviewed, ask:**

```json
{
  "questions": [
    {
      "question": "Are there additional acceptance criteria needed for this user story?",
      "header": "More Criteria",
      "options": [
        {
          "label": "Add another scenario",
          "description": "There's an edge case or behavior we need to test"
        },
        {
          "label": "Done with this story",
          "description": "All acceptance criteria for this story are complete"
        }
      ],
      "multiSelect": false
    }
  ]
}
```

**Step 4.3: Loop Back to Phase 3**

After completing acceptance criteria for current story, return to Phase 3 Step 3.2(e) to ask if more user stories are needed.

### Phase 5: Non-functional Requirements 🔄 INTERACTIVE

**Step 5.1: Draft Sections**

Write the following sections based on context:
- Performance (latency, throughput, caching)
- Reliability (uptime, error handling)
- Security (data protection, compliance)
- Scalability (growth projections)
- Maintainability (code quality, monitoring)

**Step 5.2: Present for Review**

Show the draft and ask:

```json
{
  "questions": [
    {
      "question": "Are there additional quality attributes or constraints we should specify?",
      "header": "NFR Review",
      "options": [
        {
          "label": "Approve as-is",
          "description": "Non-functional requirements are comprehensive"
        },
        {
          "label": "Add performance requirements",
          "description": "Need to specify additional latency, throughput, or caching needs"
        },
        {
          "label": "Add security requirements",
          "description": "Need to specify data protection, auth, or compliance needs"
        },
        {
          "label": "Add other requirements",
          "description": "Reliability, scalability, or maintainability needs"
        }
      ],
      "multiSelect": true
    }
  ]
}
```

**Step 5.3: Iterate if Needed**

For each selected addition:
- Ask user to describe the requirement
- Draft the specific requirement
- Add to appropriate section

**CHECKPOINT:** Do not proceed to Phase 6 until NFRs are approved.

### Phase 6: Success Metrics & Dependencies

**Step 6.1: Draft Success Metrics**

Based on Goals from Phase 2, write measurable KPIs:
```markdown
## Success Metrics

- [Metric 1]: [Current baseline] → [Target]
- [Metric 2]: [Current baseline] → [Target]
```

**Step 6.2: Draft Dependencies**

List technical and business dependencies:
```markdown
## Dependencies

**Technical:**
- [Dependency 1]

**Business:**
- [Dependency 1]
```

**Step 6.3: Quick Confirmation**

Present both sections and ask for quick approval or additions.

### Phase 7: Out of Scope & Priorities

**Step 7.1: Draft Out of Scope**

List what we're NOT building:
```markdown
## Out of Scope

- [Item 1]
- [Item 2]
```

**Step 7.2: Add Priority Breakdown (Optional)**

Apply MoSCoW framework to requirements:
```markdown
## Priority Breakdown

**MUST:**
- [Critical requirement]

**SHOULD:**
- [Important but not critical]

**COULD:**
- [Nice to have]

**WON'T:**
- [Out of scope]
```

**Step 7.3: Quick Confirmation**

Ask user to confirm or add items.

### Phase 8: Tasks (Optional)

**Step 8.1: Ask if Tasks Section Needed**

```json
{
  "questions": [
    {
      "question": "Should I generate a high-level task breakdown?",
      "header": "Tasks",
      "options": [
        {
          "label": "Yes, add tasks section",
          "description": "Generate implementation tasks with dependencies"
        },
        {
          "label": "No, skip tasks",
          "description": "PRD is for requirements only, planning comes later"
        }
      ],
      "multiSelect": false
    }
  ]
}
```

**Step 8.2: If Yes, Generate Tasks**

Create logical task groups with dependencies:
```markdown
## Tasks

### [Group 1] (Must complete before [Group 2])
- [ ] [Task description]

### [Group 2] (Depends on: [Group 1])
- [ ] [Task description]
```

**CRITICAL:** NEVER include time estimates in tasks.

### Phase 9: Final Review & Save 🔄 INTERACTIVE

**Step 9.1: Red Flag Check**

Review the complete PRD for:
- ❌ Any time estimates ("Week 1", "2 days", "Q1")
- ❌ Vague goals ("improve experience")
- ❌ Technical architecture in user stories
- ❌ Acceptance criteria not in Gherkin format
- ❌ Unquantified criteria ("fast", "good", "works well")
- ❌ More than 4 steps in Gherkin scenarios
- ❌ Multiple behaviors in one scenario
- ❌ Missing business justification
- ❌ Missing success metrics

**Step 9.2: Present Complete PRD**

Show the complete PRD to user.

**Step 9.3: Final Approval**

```json
{
  "questions": [
    {
      "question": "Is the PRD ready to save?",
      "header": "Final Review",
      "options": [
        {
          "label": "Approve and save",
          "description": "PRD is complete and ready for implementation planning"
        },
        {
          "label": "Needs revisions",
          "description": "Some sections need adjustment before saving"
        }
      ],
      "multiSelect": false
    }
  ]
}
```

**Step 9.4: Determine Storage Location**

Apply storage rules:
- Multi-module or cross-application: `resources/prd/[FeatureName]/prd-[name].md`
- Single module: `[ModulePath]/resources/prd/prd-[name].md`

**Step 9.5: Save PRD**

Use `Write` tool to save to determined location.

**Step 9.6: Confirm Completion**

Inform user:
```
PRD saved to: [file-path]

Next steps:
- Use this PRD as input for implementation planning
- Share with stakeholders for alignment
- Update as requirements evolve
```


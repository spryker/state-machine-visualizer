---
name: create-tech-plan
description: Create Technical Specification Plan for New Spryker Features
user-invocable: true
agent: general-purpose
allowed-tools: Bash(git:*),LSP,Read,Search
disable-model-invocation: true
---

# Create Technical Specification Plan

## Purpose

Generate a collaborative technical specification template for new Spryker features. The workflow allows the user to define high-level requirements, then the assistant fills in architectural details.

## Workflow

### Step 1: Create Template (Assistant)

When user requests a tech spec, create a template file in `.claude/local-plans/[ticket-number]-[feature-name]-tech-spec.md`

You need only a feature name to create the template, the ticket number can be added later.

**Template structure:**
```markdown
# [Feature Name] - Technical Specification

> **Status**: Draft - Requirements Phase
> **Created**: [date]
> **Ticket**: [JIRA link if provided]

## 1. Overview & Business Context

### Problem Statement
[User fills: What problem are we solving?]

### Business Goals
[User fills: What are the business objectives?]

### Target Users
[User fills: Who will use this feature?]

## 2. Requirements

### Functional Requirements
[User fills: What should the feature do?]
- [ ] Requirement 1
- [ ] Requirement 2

### Non-Functional Requirements
[User fills: Performance, security, scalability requirements]
- Performance:
- Security:
- Scalability:

### Acceptance Criteria
[User fills: How do we know when this is done?]
1.
2.

## 3. High-Level Design Vision

### Affected Layers
[User fills: Which Spryker layers? Zed/Yves/Client/Glue/Service]
- [ ] Zed (Backend)
- [ ] Yves (Storefront)
- [ ] Client (RPC/Storage)
- [ ] Glue (REST API)
- [ ] Service (Utilities)

### Module Scope
[User fills: New module or existing? Which modules?]
- New Module:
- Existing Modules to modify:

### External Dependencies
[User fills: Any third-party APIs, services, libraries?]
-

### Data Flow (High-Level)
[User fills: Brief description of how data flows through the system]


## 4. Constraints & Considerations

### Technical Constraints
[User fills: Any technical limitations or requirements?]
-

### Timeline
[User fills: Any deadlines or milestones?]
-

## 5. Testing Strategy

### Automated Tests
[User fills: What automated tests will be written?]

### Additional Testing
[User fills: Any additional manual testing required?]

---
# STOP HERE - User fills sections above, then notify Assistant for detailed planning
---

## 5. Detailed Architecture (Assistant fills after user input)

### Component Structure
[Assistant fills: Detailed module/component breakdown]

### Data Structures
[Assistant fills: Transfer objects, database schema]

### API Design
[Assistant fills: Facade methods, plugin interfaces]

### Integration Points
[Assistant fills: How components connect]

## 7. Implementation Plan (Assistant fills)

### Phase 1: Foundation
[Assistant fills: Core structure, transfers, schema]

### Phase 2: Business Logic
[Assistant fills: Models, facade, business layer]

### Phase 3: Integration
[Assistant fills: Plugins, wiring, configuration]

### Phase 4: Testing
[Assistant fills: Test strategy and coverage]

## 8. Testing Strategy (Assistant fills)

### Test Coverage
[Assistant fills: What and how to test]

### Test Scenarios
[Assistant fills: Key test cases]

### Additional Testing
[Assistant fills: according to the user input]

## 9. Open Questions & Risks

### Questions for User
[Assistant fills: Questions discovered during planning]

### Technical Risks
[Assistant fills: Identified risks and mitigation]

### Dependencies & Blockers
[Assistant fills: What needs to happen first]
```

### Step 2: User Input Phase

User fills in sections 1-5:
- Overview & Business Context
- Requirements
- High-Level Design Vision
- Constraints & Considerations
- Testing Strategy

User notifies Assistant when ready for detailed planning to continue.

### Step 3: Detailed Planning (Assistant)

When user indicates sections 1-5 are complete:

1. **Read and analyze** the user's input
2. **Use LSP Server** to research existing codebase if needed:
   - Find similar implementations
   - Locate relevant interfaces and plugins
   - Identify affected modules

3. **Ask clarifying questions** based on the requirements:
   ```
   I've reviewed your requirements. I have some questions:

   1. [Specific question about requirement X]
   2. [Clarification needed for Y]
   3. [Technical decision: Option A or B?]
   ```

4. **After answers received**, fill in sections 5-9:
   - Detailed architecture design
   - Implementation plan with phases
   - Testing strategy
   - Document open questions and risks

5. **Iterate** if needed based on user feedback

6. **Remove unneeded sections**: not all sections are required for every feature, so remove sections that are not relevant.

## Commands

### Initialize new tech spec
```
Create tech spec template for [TICKET-NUMBER] [feature-name]
```

### Continue planning (after user fills requirements)
```
Continue with tech spec planning for [file-name]
- I filled in requirements sections
- Ready for detailed architecture
```

### Review and refine
```
Review tech spec [file-name] and suggest improvements
```

## Quality Checks (Assistant performs in Step 3)

- [ ] Requirements are clear and complete
- [ ] Impementation plan is present
- [ ] Transfer objects and schema defined
- [ ] Testing strategy appropriate
- [ ] Dependencies identified
- [ ] Removed not needed sections


# Skill Specification: plan-integration

**Status:** 📋 Specification Only - Not Yet Implemented

This skill doesn't exist yet. This document serves as the specification for future implementation.

## Purpose

Execute planning files autonomously, implementing each user story with quality gate validation after each story.

## Skill Metadata

```yaml
name: plan-integration
description: Use when executing implementation plans from planning files. Autonomously implements user stories with quality gate validation after each story.
```

## Core Workflow

```mermaid
graph TD
    start((Load Planning File))
    extract_metadata[Extract:<br/>• Documentation paths<br/>• Quality gates<br/>• User stories]

    next_story[Select Next User Story]
    read_story[Read:<br/>• Acceptance criteria<br/>• Files to create<br/>• Files to modify<br/>• Test requirements]

    implement_files[Implement Files:<br/>1. Create new files<br/>2. Modify existing files<br/>3. Create tests]

    run_quality_gates[Run Quality Gates:<br/>• Tests<br/>• Static analysis<br/>• Linters]

    gates_pass{Quality Gates Pass?}
    fix_failures[Fix Failures]

    mark_complete[Mark User Story Complete]
    more_stories{More User Stories?}

    final_validation[Final Validation:<br/>• All tests pass<br/>• All quality gates pass<br/>• No unimplemented stories]

    done((Implementation Complete))

    start --> extract_metadata
    extract_metadata --> next_story
    next_story --> read_story
    read_story --> implement_files
    implement_files --> run_quality_gates
    run_quality_gates --> gates_pass

    gates_pass -->|no| fix_failures
    gates_pass -->|yes| mark_complete
    fix_failures --> run_quality_gates

    mark_complete --> more_stories
    more_stories -->|yes| next_story
    more_stories -->|no| final_validation

    final_validation --> done
```

## Key Responsibilities

### 1. Planning File Parsing

Extract structured data from planning file:

**Extract:**
- User stories in order (US-001, US-002, etc.)
- Files to create with absolute paths
- Files to modify with absolute paths
- Quality gate commands
- Documentation reference paths

**Validate:**
- All paths are absolute (no relative paths)
- All user stories have acceptance criteria
- All user stories have test requirements
- Quality gate commands are runnable

**Error handling:**
- Invalid planning file format → Report error, cannot proceed
- Missing required sections → Report what's missing
- Relative paths found → Report error (planning file must use absolute paths)

### 2. Per-Story Implementation

For each user story in order:

**Step 1: Read story details**
- Acceptance criteria from PRD (copied in planning file)
- Files to create (absolute paths)
- Files to modify (absolute paths)
- Test file specifications
- Commands to run after implementation

**Step 2: Create new files**
- Use Write tool for each file in "Files to Create" section
- Follow documentation patterns (paths in planning file header)
- Apply Spryker layer conventions
- Follow coding standards (CLAUDE.md)

**Step 3: Modify existing files**
- Use Read tool to load current content
- Use Edit tool for specific changes
- Preserve existing code not affected by story
- Follow established patterns in existing code

**Step 4: Create tests**
- Create test files per acceptance criteria
- Test method naming: `testGiven[Context]When[Action]Then[ExpectedResult]`
- Follow Codeception patterns (given/when/then structure)
- Use Arrange/Act/Assert/Expect pattern in test body

**Step 5: Run quality gates**
- Execute quality gate commands from planning file
- Parse output for pass/fail
- Capture error messages if failures

**Step 6: Fix failures (if needed)**
- Analyze failure messages
- Apply fixes
- Re-run quality gates
- Repeat up to `max_fix_attempts` (default: 3)

**Step 7: Mark story complete**
- If quality gates pass, mark story complete
- Provide progress update to user
- Proceed to next story

**If quality gates fail after max attempts:**
- Stop implementation
- Report failures to user
- Wait for guidance (fix manually, skip story, adjust approach)

### 3. Quality Gate Execution

Run commands specified in planning file's "Quality Gates" section.

**Common quality gates:**
```bash
# Tests
docker/sdk testing codecept run -c codeception.yml

# Static analysis
docker/sdk cli vendor/bin/phpstan analyze

# Code style
docker/sdk cli vendor/bin/phpcs --standard=ruleset.xml
```

**Parse results:**
- Exit code 0 = pass
- Exit code non-zero = fail
- Capture stdout/stderr for failure analysis

**Failure handling:**
- Parse error messages to identify issues
- Apply fixes based on error type:
  - Test failures → Fix implementation logic
  - Type errors → Add type hints or fix types
  - Style violations → Apply formatting fixes
- Re-run quality gates after fixes
- Escalate if fixes don't resolve failures

### 4. Progress Tracking

Provide user updates after each story:

**Progress message format:**
```
[US-001] Add email_verified column to customer table
✓ Modified spy_customer.schema.xml
✓ Modified customer.transfer.xml
✓ Created CustomerPersistenceTest.php
✓ Quality gates passed

Completed 1/5 stories. Proceeding to US-002...
```

**Include:**
- Story identifier (US-001)
- Story title
- Files created/modified
- Quality gate status
- Progress ratio (X/Y stories)

## Parameters

### Input Parameters

**planning_file_path** (required)
- Type: string
- Description: Absolute path to planning file
- Validation: File must exist, must be readable

**checkpoint_commits** (optional, default: false)
- Type: boolean
- Description: Create git commit after each story
- When true: Commit after each story with message "[US-XXX] Implemented [story title]"

**max_fix_attempts** (optional, default: 3)
- Type: integer
- Range: 1-10
- Description: Maximum attempts to fix quality gate failures before escalating

## Outputs

### Success Output

**Scenario:** All stories implemented, all quality gates pass

```
Implementation complete!

Summary:
- User stories implemented: 5/5
- Files created: 12
- Files modified: 8
- Tests created: 5
- Quality gates: ✓ All passed

Ready for review-integration validation.
```

### Failure Output

**Scenario:** Quality gates fail after max attempts

```
Implementation failed at story US-003.

Summary:
- User stories completed: 2/5 (US-001, US-002)
- User stories failed: 1 (US-003)
- User stories remaining: 2 (US-004, US-005)

Failure details:
Story US-003: Add email verification token validation
- Files created: CustomerValidator.php, CustomerValidatorTest.php
- Files modified: CustomerFacade.php
- Quality gate failures after 3 attempts:
  - Test failure: testGivenInvalidTokenWhenValidatingThenReturnsFalse
    Expected: false, Got: true
  - Static analysis error: CustomerValidator.php:45 - Undefined property

Recommendation: Manual investigation needed.
```

### Partial Output

**Scenario:** Some stories implemented, blocked on quality gate

```
Implementation partially complete.

Summary:
- User stories completed: 3/5 (US-001, US-002, US-003)
- User stories in progress: 1 (US-004)
- User stories remaining: 1 (US-005)

Current status:
Story US-004: Send verification email to customer
- Files created: EmailSender.php
- Files modified: CustomerFacade.php
- Quality gate failures (attempt 2/3):
  - Test failure: testGivenNewCustomerWhenRegisteredThenEmailSent
    Expected email not sent

Next step: Analyzing test failure and applying fix...
```

## Error Handling

### Error: Planning File Not Found

```
Error: Cannot load planning file

Path: /path/to/nonexistent-plan.md
Reason: File not found

Please verify the planning file path is correct.
```

### Error: File Path Not Absolute

```
Error: Planning file contains relative paths

Planning files must use absolute paths for all files.

Found relative paths:
- src/Pyz/Zed/Customer/Business/CustomerFacade.php
- tests/CustomerTest.php

Expected absolute paths like:
- /path/to/project/src/Pyz/Zed/Customer/Business/CustomerFacade.php
- /path/to/project/tests/CustomerTest.php

Please regenerate planning file with absolute paths.
```

### Error: Quality Gate Command Failed

```
Error: Quality gate command execution failed

Command: docker/sdk testing codecept run -c codeception.yml
Exit code: 1
Attempts: 3/3

Last error output:
[Test failures and error messages]

Recommendation:
This appears to be a logic error that requires manual investigation.
Consider:
1. Review test expectations vs actual behavior
2. Check if acceptance criteria misunderstood
3. Verify business logic implementation
```

### Error: Documentation Path Invalid

```
Warning: Documentation path in planning file not found

Path: /path/to/Customer/Zed/resources/docs/README.md
Reason: File not found

Impact: Cannot apply documented patterns for implementation.

Recommendation:
- Create documentation using module-documentation skill, OR
- Regenerate planning file without documentation references
```

## Integration Points

### Triggered By

- User invokes skill directly: "Execute planning file at /path/to/plan.md"
- Main Flow Step 3.1: After planning file reviewed and approved
- Variant A Step 3.1: After planning file reviewed (no doc checks)
- Variant D Step 3.1: After planning file reviewed (docs guaranteed)

### Triggers

**After successful completion:**
- Automatically invoke `review-integration` skill to validate implementation

**After failure:**
- Report to user, wait for guidance
- User may:
  - Provide manual fix and ask to continue
  - Skip problematic story and continue
  - Abort implementation

### Uses

- **Documentation**: Reads documentation paths from planning file header
- **Coding standards**: Applies patterns from CLAUDE.md
- **Testing framework**: Uses Codeception conventions
- **Quality gates**: Executes commands specified in planning file

## Implementation Notes

### Planning File Format Expected

```markdown
# Implementation Plan: [Feature Name]

## Documentation Used
- [ModuleName] (Zed layer): [absolute path to docs]
- [ModuleName] (Glue layer): [absolute path to docs]

## Documentation Missing
- [ModuleName]: No documentation found (should be created)

## Quality Gates
```bash
docker/sdk testing codecept run -c codeception.yml
docker/sdk cli vendor/bin/phpstan analyze
```

---

## [US-001]: [User Story Title]

### Acceptance Criteria
[Gherkin scenarios from PRD]

### Files to Create

**File:** [absolute path]
**Purpose:** [What this file does]
**Requirements:**
- [Specific implementation details]
- [Follow patterns from documentation]
- [Dependencies/imports needed]

### Files to Modify

**File:** [absolute path]
**Changes needed:**
- [Specific modifications]
- [Why this change is needed]

### Testing

**Test File:** [absolute path to test]
**Test Methods:**
- testGiven[Context]When[Action]Then[ExpectedResult]()

### Commands to Run
```bash
[Commands needed after implementing this story]
```

---

[Repeat for each user story]
```

### Coding Standards to Apply

From CLAUDE.md:
- Constants use type hints
- Interfaces have doc-blocks, implementations use @inherit
- Minimize doc-blocks (only for array types or non-obvious code)
- Always add new line before PHP statements
- Max nesting level is TWO
- Always use early return over if/else
- Prefer sprintf over string concatenation
- Prefer protected over private

### Test Patterns to Follow

From CLAUDE.md:
- Use Codeception framework
- Method naming: `testGiven[Context]When[Action]Then[ExpectedResult]`
- Expressive test method names with proper grammar
- Four-part structure: Arrange, Act, Assert, Expect
- Max three lines of code per test body (use helpers if needed)
- Setup per test method (never global setup)

## Example Usage

### Example 1: Simple Execution

```
User: "Execute the planning file at /path/to/EmailVerification-plan.md"

AI: [Invokes plan-integration skill]
AI: "Loaded planning file. Found 5 user stories with quality gates.
     Starting implementation...

     [US-001] Add email_verified column to customer table
     ✓ Modified spy_customer.schema.xml
     ✓ Modified customer.transfer.xml
     ✓ Created CustomerPersistenceTest.php
     ✓ Running commands: propel:install, transfer:generate
     ✓ Quality gates passed

     Completed 1/5 stories. Proceeding to US-002...

     [US-002] Generate verification token on registration
     ✓ Modified CustomerFacade.php
     ✓ Created EmailVerifier.php
     ✓ Created EmailVerifierTest.php
     ✓ Quality gates passed

     Completed 2/5 stories. Proceeding to US-003...

     [... continues for remaining stories ...]

     Implementation complete!
     All 5 user stories implemented, all quality gates passed.

     Invoking review-integration to validate against PRD..."
```

### Example 2: With Checkpoint Commits

```
User: "Execute /path/to/plan.md with checkpoint commits after each story"

AI: [Invokes plan-integration with checkpoint_commits=true]
AI: "[US-001] Add email_verified column to customer table
     ✓ Implementation complete
     ✓ Quality gates passed
     ✓ Created checkpoint commit: 'US-001: Add email_verified column to customer table'

     [US-002] Generate verification token
     ✓ Implementation complete
     ✓ Quality gates passed
     ✓ Created checkpoint commit: 'US-002: Generate verification token'

     [... continues ...]"
```

### Example 3: Quality Gate Failure

```
User: "Execute /path/to/plan.md"

AI: "[US-001] Add email_verified column
     ✓ Files created/modified
     ✓ Quality gates passed
     Completed 1/3 stories.

     [US-002] Generate verification token
     ✓ Files created/modified
     ✗ Quality gates failed (attempt 1/3)
       - Test failure: testGivenNewCustomerWhenRegisteredThenTokenGenerated
         Expected token, got null
     Analyzing failure and applying fix...

     ✓ Fix applied: Added token generation in CustomerEmailVerifier
     ✓ Quality gates passed (attempt 2/3)
     Completed 2/3 stories.

     [... continues ...]"
```

### Example 4: Escalation After Max Attempts

```
User: "Execute /path/to/plan.md"

AI: "[US-001] ✓ Complete
     [US-002] ✓ Complete

     [US-003] Send verification email
     ✓ Files created/modified
     ✗ Quality gates failed (attempt 1/3)
       - Test failure: email not sent
     Applying fix...

     ✗ Quality gates failed (attempt 2/3)
       - Test failure: email not sent (still failing)
     Applying different fix...

     ✗ Quality gates failed (attempt 3/3)
       - Test failure: email not sent (persists)

     Escalation: Cannot resolve quality gate failure after 3 attempts.

     Failure analysis:
     - Test expects email sent via Mail module
     - EmailSender calls MailFacade::sendMail()
     - Test shows no emails in queue

     Possible issues:
     - Mail module not configured correctly in test environment
     - Mock/stub needed for MailFacade in test
     - Integration test needed instead of unit test

     Recommendation: Manual investigation of Mail module integration.

     Progress: 2/5 stories complete, blocked on US-003."
```

## Future Enhancements

Potential improvements for future versions:

1. **Parallel story execution**: If stories are independent, execute in parallel
2. **Incremental commits**: Commit after each file instead of each story
3. **Rollback on failure**: Auto-rollback story changes if quality gates fail
4. **Smart fix suggestions**: Use AI to analyze failure patterns and suggest fixes
5. **Progress persistence**: Save progress to resume after interruption
6. **Dependency detection**: Auto-detect story dependencies from file conflicts
7. **Performance monitoring**: Track implementation time per story for estimation

## Related Skills

- **review-integration**: Automatically invoked after successful implementation
- **fix-implementation-drift**: Invoked if review-integration detects drift
- **prd-to-planning**: Generates planning files that this skill executes

## Status

This skill specification is complete and ready for implementation.

**Implementation requirements:**
- Planning file parser
- File creation/modification logic
- Quality gate executor with failure analysis
- Progress tracking and reporting
- Error handling and escalation
- Integration with review-integration skill

---

**Last Updated:** 2026-01-27

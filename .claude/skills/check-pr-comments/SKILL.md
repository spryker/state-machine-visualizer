---
name: check-pr-comments
description: Get Github PR unresolved comments and create an interactive plan to fix them
allowed-tools: Bash(git:*),Bash(gh:*),Read,Write,Edit,AskUserQuestion,Skill
user-invocable: true
agent: general-purpose
context: fork
disable-model-invocation: true
---

# PR Review Comments Resolution Workflow

This command helps you systematically address all unresolved PR review comments with human oversight at each step.

## Step 1: Get Current PR Information

1. Determine the PR number for current branch: `gh pr view --json number -q .number`
2. Get PR URL: `gh pr view --json url -q .url`

## Step 2: Fetch Unresolved Comments

First, fetch PR details including the title:
```bash
gh pr view <pr-number> --json title,url,headRefName --jq '{
  title: .title,
  url: .url,
  branch: .headRefName
}'
```

Fetch all review comments from the PR:
```bash
gh api repos/:owner/:repo/pulls/<pr-number>/comments --jq '.[] | {
  id: .id,
  author: .user.login,
  body: .body,
  path: .path,
  line: .line,
  diff_hunk: .diff_hunk,
  created_at: .created_at
}'
```

Also fetch conversation comments:
```bash
gh pr view <pr-number> --json comments --jq '.comments[] | select(.isMinimized == false) | {
  author: .author.login,
  body: .body,
  createdAt: .createdAt
}'
```

## Step 3: Create Resolution Plan File

Create temporary plan with name like: `pr-comments-resolution-plan-local-{unique-ending}.md`

____________________________________________________________________________________
**File Structure:**

`````markdown
# PR #<number> Comments Resolution Plan

**Generated:** <timestamp>
**PR:** <pr-url>
**PR name:** <pr-name>
**Branch:** <branch-name>
**Total Comments:** <count>

---

## Comment 1: <Short descriptive title>

**Author:** @<username>
**File:** `<file-path>:<line-number>`
**Created:** <date>

### Original Comment:
```
<full-comment-body>

### Code Context:
```<language>
<relevant-code-snippet>
```

### User Answer if present:
```
<user-answer>
```

### Proposed Resolution:
<detailed-explanation-of-fix>

**Changes Required:**
- File: `<file-path>`
- Action: <what-needs-to-be-done>
- Impact: <potential-side-effects>


### Status: [ ] Pending Review

---

## Comment 2: <Short descriptive title>

`````
____________________________________________________________________________________

## Step 4: Interactive Resolution Process

For each comment, follow this workflow:

### 4.1 Present Comment to User

Display:
- Comment number and total (e.g., "Comment 1 of 5")
- Author and context
- Original comment text
- Relevant code snippet
- Proposed resolution

### 4.2 Ask User for Decision

Use `AskUserQuestion` with options:
- **"Proceed with proposed fix (Recommended)"** - Implement the suggested resolution
- **"Skip for now"** - Mark as skipped, move to next comment
- **"Modify approach"** - Ask user to describe alternative solution
- **"Mark as resolved"** - Comment already addressed, update plan only
- **"Answer"** - Answer comment but ask user what to answer

### 4.3 Implement Fix (if approved)

1. Read the relevant files
2. Make necessary code changes using Edit tool
3. Update plan file: Change status to `[x] Completed`

**СRITICAL: DO NOT COMMIT CHANGES!**

### 4.5 Move to Next Comment

Update the plan file with progress and repeat for next comment.

## Step 5: Final Actions

After all comments are processed:

1. **Validate all changes:**
   - Always Run `/validate-diff` command
   - Runs sniffers, phpmd, and phpstan on the diff
   - Fix any validation errors found

2. **Run tests for affected modules:**
   - Use `/run-codecept` command to run tests for affected modules
   - Ensures all changes work correctly together
   - Fix any failing tests before pushing
   - Suggest additional testing to User
   - Wait for the feadback from User about testing

3. **Update plan file:**
   - Add summary section at top showing completion stats
   - Mark overall status as "All Resolved" or "Partially Resolved"

4. **Answer PR review comments:**
   - Answer each comment on GitHub indicating how it was resolved
   - Be brief and direct
   - Do not include any additional context
   - Mention it was automatic reply by AI

5. **Suggest for user to review changes and push:**

6. **Suggest Removing plan file**

## Example Interaction

```
Claude: "I found 3 unresolved comments on PR #209. I've created a resolution plan
        in .pr-comments-resolution-plan.md. Let me walk through them one by one."

Claude: "Comment 1 of 3
        Author: @reviewer
        File: src/Spryker/Twig/TwigConfig.php:194
[create-pr.md](create-pr.md)
        Comment: 'The inline comment should explain why we reverse the array'

        Proposed fix: Add clarifying comment explaining namespace priority order

        Proceed with this fix?"

User: [Selects "Proceed with proposed fix"]

Claude: "Comment 1 completed. Moving to Comment 2 of 3..."
```

## Output Format

At the end, display:
```
✓ PR Comments Resolution Summary

PR #209: SUPESC-1047: Fix Twig namespace resolution
Branch: bugfix/supesc-1047-twig-resolve-new-namespace

Total Comments: 3
- Completed: 2
- Skipped: 1
- Failed: 0
```

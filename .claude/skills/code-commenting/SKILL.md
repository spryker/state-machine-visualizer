---
name: code-commenting
description: >
  Reviews PHP code changes in a git branch (compared to master) and identifies places that would benefit from inline comments or PHPDoc class doc-blocks. Use this skill whenever a developer asks to review comments in a branch, check documentation quality, find undocumented code, suggest inline comments, or audit PHPDoc blocks for changed files. Also trigger when the user says things like "review my branch for comments", "check docs on my changes", "add comments to my PR", or "what needs documenting in this diff". The skill runs git diff, analyzes changed PHP files, proposes comment and doc-block additions one by one, and optionally applies them directly to the files.
---

# Git Comment Reviewer

Analyzes PHP code changed in a git branch vs master, identifies opportunities for inline comments and PHPDoc class doc-blocks, and proposes them to the developer one at a time for approval.

---

## Workflow Overview

1. **Discover changed files** — run `git diff` to find PHP files changed vs master
2. **Analyze each file** — read the full file for context, focus review on changed hunks
3. **Build a proposal list** — identify missing/weak comments and doc-blocks
4. **Present proposals one by one** — show a before/after diff for each suggestion
5. **Apply on approval** — write accepted changes directly to the file

---

## Step 1: Discover Changed PHP Files

```bash
git diff origin/master...HEAD --name-only -- '*.php'
```

If `origin/master` fails, try `master` or ask the user which base branch to compare against.

Also get the full diff for context:
```bash
git diff origin/master...HEAD -- '*.php'
```

If the repo has no remote tracking branch, fall back to:
```bash
git diff master...HEAD --name-only -- '*.php'
```

---

## Step 2: Analyze Changed Files

For each changed PHP file:

1. Read the **full file content** (not just the diff) — context is essential for good suggestions
2. Cross-reference with the diff to identify which lines/blocks were added or modified
3. Evaluate the changed code against the two categories below

---

## Comment Categories

### A) Inline Comments

Look for changed code that lacks comments and where a comment would genuinely help a future developer. Prioritize:

- **Complex logic** — non-obvious conditionals, bitwise ops, regex, math formulas
- **Business rules** — "why" decisions baked into code (magic numbers, special-case handling)
- **Side effects** — code that triggers something non-obvious (events, cache busting, DB writes hidden in getters)
- **Workarounds / hacks** — anything that looks wrong but is intentional
- **Algorithm steps** — multi-step processes where naming alone doesn't tell the story

**Do NOT suggest comments for:**
- Self-explanatory code (`$user->save()`, simple assignments)
- Code that already has a clear, accurate comment
- Getters/setters with obvious names
- Code outside the changed hunks (unless a class doc-block is missing)

### B) PHPDoc Class Doc-Blocks

Check every class, interface, or trait that appears in the changed files. Flag it if:

- It has **no doc-block at all**, OR
- Its doc-block has **no `@package`-level description** (just tags, no prose)

A good class doc-block must include:
1. **What** the class is (one sentence)
2. **Why** it exists / what problem it solves (one sentence, if not obvious)

**Format:**
```php
/**
 * Handles authentication token lifecycle for API consumers.
 *
 * Exists separately from the User model to keep token rotation logic
 * isolated and testable without a full user context.
 */
class ApiTokenManager
```

Also check `@method`, `@property` tags if the class uses magic methods — suggest them if missing and relevant.

---

## Step 3: Build the Proposal List

Collect all suggestions into an ordered list before presenting anything. Each proposal has:

- **File** path (relative to repo root)
- **Type**: `inline-comment` or `class-docblock`
- **Location**: line number(s) or method name
- **Before**: the original code snippet (3–10 lines of context)
- **After**: the same snippet with the comment/doc-block inserted
- **Rationale**: one sentence explaining why this helps

Order proposals: class doc-blocks first (file-level understanding), then inline comments top-to-bottom within each file.

---

## Step 4: Present Proposals One by One

Tell the user upfront how many proposals you found:

> "I found **N suggestions** across X files — I'll walk you through them one at a time. For each one, just say **yes** to apply it, **no** to skip, or **edit** if you want to tweak the wording before applying."

Then for each proposal, present:

```
─────────────────────────────────────────
Suggestion 2 of N  |  inline-comment  |  src/Services/PaymentService.php:87
─────────────────────────────────────────
WHY: This retry loop has a non-obvious exponential backoff that will confuse maintainers.

BEFORE:
  $delay = pow(2, $attempt) * 100;
  usleep($delay * 1000);

AFTER:
  // Exponential backoff: delay doubles with each retry (100ms, 200ms, 400ms…)
  $delay = pow(2, $attempt) * 100;
  usleep($delay * 1000);
─────────────────────────────────────────
Apply this? (yes / no / edit)
```

Wait for the user's response before moving to the next proposal.

---

## Step 5: Apply Changes

**On "yes":** Use `str_replace` (or write the file) to insert the comment/doc-block exactly as shown. Confirm: `✓ Applied. Moving to next suggestion…`

**On "no":** `Skipped. Moving on…`

**On "edit":** Ask what they'd like changed, revise the suggestion inline, show the updated diff, then ask again.

After all proposals are done, print a summary:

```
─────────────────────────────────────────
Review complete!
Applied:  X changes
Skipped:  Y suggestions
─────────────────────────────────────────
```

Optionally suggest: `Run git diff to see all applied changes before committing.`

---

## Quality Rules

- **Be conservative** — one well-placed comment beats three obvious ones
- **Write for the next developer, not the current one** — assume they don't know the context
- **Comments explain WHY, not WHAT** — the code already says what; comments say why
- **Don't paraphrase the code** — `// increment counter` above `$count++` is noise
- **Doc-blocks must add information** — don't just restate the class name

---

## Edge Cases

- **No PHP files changed**: Tell the user and stop.
- **Binary/generated files**: Skip them silently.
- **File already well-commented**: Note it briefly (`PaymentGateway.php looks well-documented — no suggestions.`) and move on.
- **Uncommitted changes**: Warn the user that unstaged changes may not appear in the diff, and suggest they `git add` first or use `git diff HEAD -- '*.php'` instead.
- **Large diffs (50+ files)**: Ask the user if they want to focus on specific directories or files first.

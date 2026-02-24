---
name: phpstan
description: Fix PHPStan errors in Spryker modules with incremental user approval
---

# PHPStan Error Fixing Process

Use this skill to systematically fix PHPStan errors in Spryker modules.

## Process

1. **Run PHPStan**: Execute `docker/sdk cli vendor/bin/spryker-dev-console code:phpstan -m {OrganizationName}.{ModuleName}`

2. **Present Errors Individually**: For each error found, present to the user:
   - File and line number
   - Error message
   - Why the error exists (explanation of the type issue)
   - Current code snippet
   - Proposed fix with explanation
   - Wait for user approval before applying

3. **Apply Approved Fixes**: Only apply fixes that the user explicitly approves

4. **Verify**: After all fixes, run PHPStan again to confirm all errors are resolved

## Important Notes

- **Always get user approval** before applying each fix
- Present one error at a time for manageable review
- Explain WHY the error exists, not just HOW to fix it
- After all fixes, run PHPStan again to verify
- User may have domain knowledge that affects the fix (e.g., knowing a value is never null)
- Use type casts when user confirms value is always set
- Use null checks when uncertain

## Example Workflow

```
1. Run PHPStan
2. Found 19 errors
3. Present Error #1: [file:line] - [description]
   - Why: [explanation]
   - Fix: [proposed solution]
4. User approves → Apply fix
5. Present Error #2...
6. Continue until all errors presented and approved
7. Run PHPStan again to verify success
```

## Commands

Run PHPStan:
```bash
docker/sdk cli vendor/bin/spryker-dev-console code:phpstan -m {OrganizationName}.{ModuleName}
```

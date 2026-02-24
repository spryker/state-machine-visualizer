---
name: spryker-ci
description: Run continuous integration tools and fix issues, run testing framework and fix failing tests.
---

# SprykerCI Fixing Process

Use this skill to systematically run continuous integration tools and fix errors in Spryker modules.

## Process

1. **Run SprykerCI**: Execute `vendor/bin/spryker-ci spryker-ci`
   - Collect each module name pattern `{OrganizationName}.{ModuleName}` e.g. Spryker.ApiPlatform for later use

2. **Results for Changed Modules**:
   When there is `module(s) failed` output:
   - Collect each module name pattern `{OrganizationName}.{ModuleName}` e.g. Spryker.ApiPlatform
   - Identify problematic
   - Why the error exists (explanation of the type issue)
   - Current code snippet
   - Proposed fix with explanation
   - Wait for user approval before applying

   When there is no `module(s) failed` output:
   - Ask the User for each `{OrganizationName}.{ModuleName}` if tests should be run

3. **Verify**: Run the full SprykerCI execution path again

## Important Notes

- **Always get user approval** before applying each fix
- Present one error at a time for manageable review
- Explain WHY the error exists / test fail, not just HOW to fix it
- User may have domain knowledge that affects the fix (e.g., knowing a value is never null)
- Use type casts when user confirms value is always set
- Use null checks when uncertain

## Example Workflow

```
1. Run SprykerCI
2. 2 module(s) failed
3. Present Failed Module #1: [OrganizationName.ModuleName]
   - What: [CS issue, PhpStan issue, composer issue]
   - Why: [explanation]
   - Fix: [proposed solution]
4. User approves → Apply fix
5. Run SprykerCI for this module again to verify success
6. Run tests for this specific module
7. Present Failed Tests for Module #1: [OrganizationName.ModuleName]
   - Why: [explanation]
   - Fix: [proposed solution]
8. User approves → Apply fix
9. Present Error #2...
10. Continue until all errors/tests presented and approved
11. Run SprykerCI again to verify success
```

## Commands

Run SprykerCI for all changed modules in this branch:
```bash
vendor/bin/spryker-ci spryker-ci
```

Run SprykerCI for one changed module in this branch:
```bash
vendor/bin/spryker-ci spryker-ci -m {OrganizationName}.{ModuleName}
```

Run tests for one changed module in this branch:
```bash
docker/sdk testing codecept run -c src/{OrganizationName}/{ModuleName}
```

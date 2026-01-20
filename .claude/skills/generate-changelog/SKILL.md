---
name: generate-changelog
description: Main workflow for AI to generate Spryker module changelogs and release tables.
allowed-tools: Bash,Read,Write,Edit
user-invocable: true
context: fork
model: haiku
agent: general-purpose
disable-model-invocation: true
---

## Workflow

1**Identify Changed Modules**
   - From context if provided by user
   - If no context, use command:
     ```bash
     git --no-pager diff $(git merge-base HEAD master)
     ```
   - Look for changes in `src/Spryker/`, `src/SprykerShop/`, `src/SprykerFeature/`
   - **IGNORE all `docker` changes**

2**Generate Changelog**
   - Follow @.github/instructions/changelog-generation-workflow.instructions.md
   - Use git commands freely (permissions granted via allowedPrompts)
   - Generate release table first, then individual changelogs

3**Write Output**
   - Format according to workflow instructions

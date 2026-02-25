---
name: static-check-diff-with-master
description: 'Run static validation commands for php files changed ahead master branch: phpcbf, phpcs, phpmd, phpstan'
allowed-tools: Bash
user-invocable: true
agent: general-purpose
disable-model-invocation: true
---

## Workflow:

- Execute `Bash(sh .claude/skills/static-check-diff-with-master/scripts/check.sh)`
- Analyse errors after command run.
- Ignore errors that are fixed by sniffer automatically and take into account what is not fixed.
- Suggest fixing issues one by one.
- Show brief summary of the validation results.
- No fancy explanations, just the facts.

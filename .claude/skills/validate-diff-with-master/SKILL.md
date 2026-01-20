---
name: validate-diff-with-master
description: Run the command with sniffers, phpmd and phpstan
allowed-tools: Bash
user-invocable: true
context: fork
agent: general-purpose
model: haiku
disable-model-invocation: false
---

## Workflow:

- Run `sh .claude/bash/validation.sh`
- Analyse errors after command run.
- Ignore errors that are fixed by sniffer automatically and take into account what is not fixed.
- Suggest fixing issues one by one.
- If validation fails start the project again.
- Show brief summary of the validation results.
- No fancy explanations, just the facts.

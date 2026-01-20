---
name: run-codecept
description: Run codecept tests for selected module or modules in context of the current session
allowed-tools: Bash(docker/sdk testing*)
argument-hint: [test, group of tests, module]
user-invocable: true
---

## Example

Use the example of command below to run codecept tests.

```bash
docker/sdk testing vendor/bin/codecept run -c %path% -g %group%
```

%path% e.g. `src/Spryker/AiFoundation/tests/SprykerTest/Client/AiFoundation/codeception.yml` is a pa/th to the codeception.yml file
%group% e.g `-g AiFoundationClientTest` is a group of tests to run

## Workflow

1. Run codecept tests for selected module or modules in context of the current session
2. Analyze results
3. Suggest fixing issues if any
4. If User agrees, fix issues one by one

## Restrictions

- Test only one module at a time
- Do not run tests in parallel

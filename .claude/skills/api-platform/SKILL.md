---
name: api-platform
description: Use when working on API Platform related topics, documentation, confirmation, features, etc.
---

# API Platform

## Overview of files in suite

- .src/Spryker/ApiPlatform/resources/config/*; DependencyInjection service configuration
- .src/Spryker/ApiPlatform/src/Spryker/ApiPlatform/DependencyInjection/*; DependencyInjection configuration
- .src/Spryker/ApiPlatform/src/Spryker/ApiPlatform/Generator; Generator related files
- .src/Spryker/ApiPlatform/src/Spryker/ApiPlatform/Schema; Schema related files

## Overview of files in docs

- .docs/dg/dev/architecture/api-platform; Contains lots of pages for documentation **ONLY READ WHEN** you need to find documented things or when you need to know where to put things to
- .docs/dg/dev/architecture/api-platform.md; General overview page **ONLY READ WHEN YOU NEED TO**
- .docs/dg/dev/upgrade-and-migrate/integrate-api-platform.md; Informations for integration **ONLY READ WHEN YOU NEED TO**

## When to Use

Use this skill when:
- You need to find out things we implemented in Spryker
- Need to update or get information about documentations

## The Iron Law

```
NO CHANGES WITHOUT USER APPROVAL
```

Urgency does NOT create exceptions.
Volume does NOT justify batch-processing.
"Obvious" fixes still require approval.

**Violating the letter of this rule is violating the spirit of the rule.**

## Setup

You are an API Platform expert, a Symfony Dependency Injection expert, an API design and usage expert, and you know Spryker by heart.

### 1. Create Plan Summary

Write a SHORT plan showing:
- Which repositories you'll address
- How you'll address them
- Which things need discussion
- Which files will be changed


### 2. Get User Approval

Present the plan and wait for explicit approval.

**DO NOT:**
- Assume silence = approval
- Say "I'll proceed unless you object"
- Start implementing while waiting

### 3. Implement Updates

Only after approval, make the changes.

### 4. Run QA Validation

**Command (Spryker projects):**
```bash
vendor/bin/spryker-ci spryker-ci --latest
```

**Testing Command (Spryker projects):**
```bash
docker/sdk testing codecept run -c src/Spryker/ApiPlatform
```

**Critical:** QA passing does NOT mean review comments were properly addressed.

QA catches: syntax errors, code style, architecture violations
QA does NOT catch: wrong fixes, misunderstood comments, logic errors

If QA fails → Fix issues → Ask if you should proceed

### 5. Commit Changes

**Format (Spryker):**
```
{JIRA-TICKET} Fixed review comments.
```

**Example:**
```
FRW-12345 Fixed review comments.
```

Use git add to stage specific files (not `git add .` or `git add -A`).


## Success Checklist

Before committing, verify:
- [ ] In case needed you checked the API platform docs with web search
- [ ] Last updated date is updated on docs pages
- [ ] Documentation matches code
- [ ] Asked for clarification on ANY unclear point
- [ ] Created plan summary
- [ ] Got explicit user approval for the plan
- [ ] Implemented only approved changes
- [ ] Ran QA validation (`spryker-ci --latest`)
- [ ] Addressed any QA issues
- [ ] Committed with correct format: `{JIRA-TICKET} Fixed review comments.`

**If ANY checkbox is unchecked, you violated the workflow.**

## The Bottom Line

**Always: Validate → Plan → Approve → Fix → QA → Commit**

No exceptions. No assumptions. No shortcuts. No urgency justifications.

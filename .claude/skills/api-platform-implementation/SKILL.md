---
name: api-platform-implementation
description: Execute an API Platform implementation plan created by the planning skill
user-invocable: true
agent: general-purpose
context: fork
---

# API Platform Implementation Skill

This skill executes the implementation plan created by the `api-platform-planning` skill. It follows the plan step-by-step, implements providers/processors, generates tests, and validates the implementation.

## When to Use

Use this skill after completing the planning phase with the `api-platform-planning` skill. The planning file must exist at `src/Spryker/{ModuleName}/resources/plan/api-planning.md`.

## What It Does

This skill:
- Reads the planning markdown file
- Implements resource and validation YAML files
- Generates API Platform resource classes
- Implements Provider and Processor classes
- Creates test infrastructure
- Runs tests using TDD approach
- Fixes issues iteratively
- Validates with Spryker CI
- Creates commits for each operation implemented

## Requirements

- Planning file must exist at the path specified
- CLAUDE.md guidelines must be followed for code style
- Docker/SDK must be available for testing
- All context from planning phase should be available in the plan file

## References

- @CLAUDE.md - Coding standards and style guidelines
- Planning file created by `api-platform-planning` skill
- @src/Spryker/ApiPlatform/resources/guides/testing-guideline.md

---

# Implement the API Platform Plan

Read through the planning [path-to-planning-markdown] file and implement it exactly as described. When there is any problem or where you get stuck, ask the user for help.

Follow the guidelines in the @CLAUDE.md file.

## Testing

### Running Tests

To build codeception files:
```bash
docker/sdk testing codecept build -c src/Spryker/[target-module-name]
```

To run tests:
```bash
docker/sdk testing codecept run -c src/Spryker/[target-module-name] --group Glue
```

Do not try to use anything else, do not cd into a directory, only execute the tests as mentioned above.

### Codeception Configuration

You may need to update the module's root `codeception.yml` to include glue tests:

Before:
```yaml
namespace: Customer
include:
    - tests/SprykerTest/Zed/Customer
```

After:
```yaml
namespace: Customer
include:
    - tests/SprykerTest/Glue/Customer
    - tests/SprykerTest/Zed/Customer
```

**IMPORTANT** When adding or updating `codeception.yml`, NEVER use `SprykerTest\Shared\Propel\Helper\TransactionHelper` — only use `SprykerTest\Shared\Propel\Helper\ConnectionHelper`, otherwise you may face issues that are very hard to debug.

### Test-Driven Development Approach

We want full test coverage for API Platform endpoints. Use a test-driven approach:

1. Start with tests on the target module
2. Find out what is required, what errors occur
3. Refine resource and validation definitions based on API responses

**Trial and error workflow:**

1. Send a request without any data — expect an exception or error indicating required fields. Add validation rules for missing required fields.
2. Update resource and/or validation files, run the code generator, try again — expect validation rules to be applied.
3. Send another request with known valid data — if successful, the happy case is done and you know minimum required data. If an error occurs, update schemas and repeat.

After the first test passes, continue with the next test until all cases are covered.

### Happy Case Testing

A happy case test is fully completed with all possible data and shows the full usage of an endpoint. Make sure this is covered.

### Exception and Validation Testing

Tests where you leave out required values or use unsupported values:
- An email field with just a plain string
- A required value MUST not be blank
- A regex validation MUST fail with wrong format
- All validation rules must be tested

### Operation-Specific Testing

#### Get Operations

- Create at least one entity before running a test
- Request the resource with an identifier like `customerReference` or `sku` — avoid database IDs
- When a database ID seems to be the only identifier available, inform the user and let them decide
- Offer to write the finding to `resources/implementation/implementation-issues.md` or continue

#### GetCollection Operations

- Create at least one (max three) entities in the database
- A request to the endpoint MUST return a collection

#### Post Operations

- Used to create new entities
- Follow the trial and error workflow above
- When a 201 response is returned, the test is done

#### Patch Operations

- Used to update an existing entity
- Ensure one entity exists in the database, then change one value
- When the response contains the changed data, the test is done
- Keep in mind: PATCH operations always use the Provider first to get the resource to change

#### Put Operations

- Used to completely overwrite an entity except the identifier
- Test that the whole data set replaces the existing one
- When the response matches the passed data, the test is done

#### Delete Operations

- We usually do not remove database entities but mark them as deleted
- StorefrontApi tests: deleted entities should not appear in Get or GetCollection
- BackendApi tests: deleted entities should still appear but be marked as deleted

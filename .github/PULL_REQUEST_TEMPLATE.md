#### Overview

- Ticket: URL_HERE

###### Optional

Reference all core PRs for auto-link back-references.

Core PRs
- URL_HERE

###### Change log

{Relevant changes for project level go here. Those will be copied to the release log for suite if necessary.}

###### CI Notice
The following test suites run **automatically** on every PR:
- Scan for Credentials
- Snyk Validation
- Standard Validation (PHP 8.4 / MySQL)
- Standard Validation / Prefer Lowest (PHP 8.3 / PostgreSQL)
- NPM Validation
- Codeception / Acceptance & API (PHP 8.4 / MariaDB)
- Codeception / Functional Tests (PHP 8.4 / MariaDB)
- Frontend & Assets in production mode (PHP 8.4)
- Robot / API (PHP 8.4 / MariaDB)
- Robot / UI (PHP 8.4 / MariaDB)
- Cypress / UI (PHP 8.4 / MariaDB)

**Additional test suites** can be triggered by adding labels:
- `run-compatibility-ci` - Runs compatibility tests (PHP 8.3 / PostgreSQL / Debian / Prefer Lowest / Dynamic Store OFF):
  - Codeception / Acceptance & API
  - Codeception / Functional Tests
  - Robot / API
  - Robot / UI
  - Cypress / UI
  - PHPStan Core Validation

- `without-context` - Runs the same tests as will be run on master without the feature context. Should be used when fixing master tests or when the PR is big and complex and/or affects a lot of things

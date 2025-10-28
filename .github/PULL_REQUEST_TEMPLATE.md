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
- Standard Validation (PHP 8.4)
- Standard Validation / Prefer Lowest (PHP 8.3)
- NPM Validation
- Codeception / Acceptance & API
- Codeception / Functional Tests
- Frontend & Assets in production mode
- Robot / API
- Robot / UI
- Cypress / UI

**Additional test suites** can be triggered by adding labels:
- `run-phpstan-core-ci` - Runs PHPStan Core Validation
- `run-ssp-latest-ci` - Runs additional SSP tests in Functional and Cypress suites
- `run-compatibility-ci` - Runs compatibility tests (PHP 8.3 / PostgreSQL / Debian / Prefer Lowest / Dynamic Store OFF):
  - Codeception / Acceptance & API
  - Codeception / Functional Tests
  - Robot / API
  - Robot / UI
  - Cypress / UI
- `run-ssp-compatibility-ci` - Runs SSP compatibility tests in Functional and Cypress suites (PHP 8.3 / PostgreSQL)

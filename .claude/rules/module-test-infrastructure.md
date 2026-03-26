**Architecture rule**
When a user story adds tests to a module that does not yet have a test suite, check and create the required infrastructure before planning the test files.

Check:
- `{ModuleName}/codeception.yml` — must exist for test runner to discover the suite
- `composer.json` `require-dev` — must include `spryker/testify`
- `composer.json` `autoload-dev` — must map `SprykerTest\\` to `tests/SprykerTest/`
- Transfer XML — any transfers used only in tests may need to be declared

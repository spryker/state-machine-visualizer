---
path: "**/*.php"
---

# PHP Code & Structure

| Rule Category                     | Directive                                                                | Details & Rationale                                                                                        |
|:----------------------------------|:-------------------------------------------------------------------------|:-----------------------------------------------------------------------------------------------------------|
| **Constants**                     | **MUST** use type hints.                                                 | `private const string STATUS = 'active';`                                                                  |
| **Interfaces**                    | Doc-block on **Interfaces**.                                             | Use `@inherit` on implementations to prevent duplication.                                                  |
| **DocBlocks**                     | **Minimalism.**                                                          | Only add doc-blocks for **array types** (`@var`, `@param`, `@return`) or when explaining non-obvious code. |
|                                   | **Omit Documentation.**                                                  | Do not document code that is obvious.                                                                      |
| **Comments**                      | Use inline comments (`//`) to describe the **"why"** for business logic. |                                                                                                            |
| **New Lines**                     | **ALWAYS** add a new line before PHP statements.                         | Exception: beginning of a method or when nesting (e.g., inside an `if` block).                             |
| **Nesting**                       | **Max nesting level is TWO.**                                            | For `if -> if -> if` or deeper logic, **extract a new method** immediately.                                |
| **Abstraction**                   | Use **abstractions/helpers** for repeated code blocks.                   | Especially for implementations of the same interface.                                                      |
| **DocBlock Text**                 | Add description after annotations **ONLY** when non-obvious.             | E.g., `@return string[] The list of user IDs to exclude.`                                                  |
| **Abbreviations**                 | Never use abbreviations. Not in comments and not in code.                | E.g., use `Fully qualified class name` over FQCN                                                           |
| **String concatination**          | Prefer sprintf.                                                          | E.g., use `sprintf('Message with data %s', $data)` over `"Message with data {$data}"`                      |
| **Prefer protected over private** | Prefer protected.                                                        | E.g., use `protected int $foo` over `private int $foo`                                                     |


# Bad & Good Practices

## If/Else

**NEVER use if/else constructs.** Always prefer early returns, early continues, or default value overrides.

❌ BAD - If/Else
✅ GOOD - Early return

❌ BAD - If/Else for assignment
✅ GOOD - Default value override

❌ BAD - If/Else in loop
✅ GOOD - Early continue

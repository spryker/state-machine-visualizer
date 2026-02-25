---
path: "**/*.php"
---

# PHP Code & Structure

| Rule Category                     | Directive                                                                           | Details & Rationale                                                                                           |
|:----------------------------------|:------------------------------------------------------------------------------------|:--------------------------------------------------------------------------------------------------------------|
| **Constants**                     | **MUST** use type hints.                                                            | `private const string STATUS = 'active';`                                                                     |
| **Interfaces**                    | Doc-block on **Interfaces**.                                                        | Use `@inherit` on implementations to prevent duplication.                                                     |
| **DocBlocks**                     | **Minimalism.**                                                                     | Only add doc-blocks for **array types** (`@var`, `@param`, `@return`) or when explaining non-obvious code.    |
|                                   | **Omit Documentation.**                                                             | Do not document code that is obvious.                                                                         |
| **Comments**                      | Use inline comments (`//`) to describe the **"why"** for business logic.            |                                                                                                               |
| **New Lines**                     | **ALWAYS** add a new line before PHP statements.                                    | Exception: beginning of a method or when nesting (e.g., inside an `if` block).                                |
| **Nesting**                       | **Max nesting level is TWO.**                                                       | For `if -> if -> if` or deeper logic, **extract a new method** immediately.                                   |
| **Abstraction**                   | Use **abstractions/helpers** for repeated code blocks.                              | Especially for implementations of the same interface.                                                         |
| **DocBlock Text**                 | Add description after annotations **ONLY** when non-obvious for iterable .          | E.g., `@return string[] The list of user IDs to exclude.`                                                     |
| **Abbreviations**                 | Never use abbreviations. Not in comments and not in code.                           | E.g., use `Fully qualified class name` over FQCN                                                              |
| **String concatination**          | Prefer sprintf.                                                                     | E.g., use `sprintf('Message with data %s', $data)` over `"Message with data {$data}"`                         |
| **Prefer protected over private** | Prefer protected.                                                                   | E.g., use `protected int $foo` over `private int $foo`                                                        |
| **Typehint instead of DocBlock**  | Use PHP 8.4 native types for all declarations. Use DocBlocks **only** for array/iterable types where the element type must be specified. | ✅ `protected int $foo` ❌ `/** @var int */ protected $foo`. For arrays: `/** @return UserTransfer[] */` |


# Bad & Good Practices

## If/Else

**NEVER use if/else constructs.** Always prefer early returns, early continues, or default value overrides.

❌ BAD - If/Else
✅ GOOD - Early return

❌ BAD - If/Else for assignment
✅ GOOD - Default value override

❌ BAD - If/Else in loop
✅ GOOD - Early continue

## Type Declarations

**ALWAYS use native PHP types. NEVER use DocBlocks as a substitute for type hints.**

❌ BAD - DocBlock instead of native type
```php
/** @var string */
protected $status;

/**
 * @param int $limit
 * @return bool
 */
public function isWithinLimit($limit)
{
    return $this->count < $limit;
}
```

✅ GOOD - Native types
```php
protected string $status;

public function isWithinLimit(int $limit): bool
{
    return $this->count < $limit;
}
```

✅ GOOD - Native return type only, no DocBlock
```php
public function getStatus(): string
{
    return $this->status;
}
```

✅ GOOD - DocBlock required for iterable element type
```php
/**
 * @return array<int, OrderTransfer>
 */
public function getOrders(): array
{
    return $this->orders;
}

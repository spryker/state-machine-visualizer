---
path:
  - "src/**/*.php"
---

**Code quality rule**
Doc-blocks MUST NOT repeat information already expressed by the method signature.

Critical instructions:
- Doc-blocks MUST NOT restate parameter types, return types, or method names that are already declared via native PHP type hints
- Doc-blocks MUST be omitted entirely when all information is captured by the native signature
- `@param` annotations MUST NOT be used when the parameter type is a scalar, object, or any non-iterable native type
- `@return` annotations MUST NOT be used when the return type is a scalar, object, or any non-iterable native type
- `@var` annotations MUST NOT be used when the variable type is declared natively
- Doc-blocks ARE allowed ONLY for array/iterable element types that cannot be expressed natively, or for non-obvious business logic explanations
- Interfaces MUST have doc-blocks describing the method contract; implementations MUST use `{@inheritDoc}` instead of duplicating the doc-block

They are only allowed to:
- Use doc-blocks for array/iterable element types: `@param array<\Generated\Shared\Transfer\OrderTransfer> $orders`, `@return array<int, \Generated\Shared\Transfer\ProductTransfer>`
- Use `{@inheritDoc}` on implementations of interface methods
- Add a doc-block with a description when explaining non-obvious business logic
- Add `@api` on facade/client/service interface methods

They are NOT allowed to:
- Repeat native type hints in doc-blocks:
```php
// BAD
/**
 * @param int $limit
 * @param string $name
 * @return bool
 */
public function isWithinLimit(int $limit, string $name): bool
{
}

// BAD
/**
 * @param ProductTransfer $productTransfer
 * @return ProductTransfer
 */
public function expandProduct(ProductTransfer $productTransfer): ProductTransfer
{
}
```
- Use `@var` when the type is already declared natively:
```php
// BAD
/** @var string */
protected string $status;

// BAD
/** @var ProductFacadeInterface */
protected ProductFacadeInterface $productFacade;
```
- Duplicate interface doc-blocks in implementations:
```php
// BAD - implementation repeating the interface contract
/**
 * Expands the product transfer with additional data.
 *
 * @param ProductTransfer $productTransfer
 * @return ProductTransfer
 */
public function expandProduct(ProductTransfer $productTransfer): ProductTransfer
{
}
```

They are only allowed to:
```php
// GOOD - no doc-block needed, signature is self-documenting
public function isWithinLimit(int $limit): bool
{
}

// GOOD - doc-block only for iterable element type
/**
 * @param array<\Generated\Shared\Transfer\OrderTransfer> $orders
 * @return array<string, \Generated\Shared\Transfer\ProductTransfer> Key represents SKU
 */
public function indexOrders(array $orders): array
{
}

// GOOD - implementation uses inheritDoc
/**
 * {@inheritDoc}
 */
public function expandProduct(ProductTransfer $productTransfer): ProductTransfer
{
}
```

WHY (this part of the instruction MUST be skipped by Agent, this block is for humans only):
- Redundant doc-blocks add noise without adding information, making code harder to read
- Native PHP type hints are authoritative and always up-to-date; doc-blocks can become stale
- Minimalist doc-blocks reduce maintenance burden when refactoring method signatures
- PHP 8+ native types cover all scalar and object types, making `@param`/`@return` duplication unnecessary

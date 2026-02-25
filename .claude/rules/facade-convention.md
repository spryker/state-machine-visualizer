---
paths: "src/{Spryker,SprykerShop,SprykerFeature}/**/*{Facade,FacadeInterface,Client,ClientInterface}.php"
---

# Spryker Facade Conventions

The convention must be followed when creating or updating Facade methods.
The convention can be **optionally** followed for Client methods if the meaning is the same.

## Facade Characteristics

Facades in Spryker **MUST** follow these rules:

| Rule | Description                                                                         |
|------|-------------------------------------------------------------------------------------|
| **Stateless** | No properties, no internal state                                                    |
| **Delegation** | Delegate all logic to internal classes                                              |
| **Layer Usage** | Used from other layers/modules, NOT from the business layer they belong to          |
| **Interface** | Must implement `*FacadeInterface` or `*ClientInterface` exposing all public methods |

---

## Facade Method Rules

### General Requirements

All facade methods **MUST**:

✅ **Naming**
- Have descriptive names related to use cases
- Examples: `getOrderCollection()`, `createOrderCollection()`, `updateProductCollection()`

✅ **Logic**
- NOT contain business logic (delegate to models)
- Use `getFactory()` to instantiate models (NOT the `new` operator)

✅ **Return Types**
- Return native types OR Transfer Objects
- NEVER return a Model or Entity

✅ **Documentation**
- Have a specification describing what the method does (the "contract")
- Include the `@api` tag

---

### Single Item vs Collection Flow

Facade methods **SHOULD NOT** expect single item flow except for:

1. **Single-entity flow only** - Proven by business cases
2. **FIFO order requirement** - No way to use collection instead

Otherwise:

| Requirement | Details |
|-------------|---------|
| **Input** | MUST accept collection: `<DomainEntity>Collection<Request/Criteria/TypedCriteria/TypedRequest>Transfer` |
| **Output** | MUST return collection: `<DomainEntity><Collection/CollectionResponse>Transfer` |
| **CUD Rules** | MUST NOT violate CUD rules (see below) |

---

## CUD Operations (Create/Update/Delete)

### Required Method Signatures

All domain entities **MUST** implement these methods:

```php
// Required
public function create<DomainEntity>Collection(
    <DomainEntity>CollectionRequestTransfer $collectionRequest
): <DomainEntity>CollectionResponseTransfer;

public function update<DomainEntity>Collection(
    <DomainEntity>CollectionRequestTransfer $collectionRequest
): <DomainEntity>CollectionResponseTransfer;

// Optional
public function delete<DomainEntity>Collection(
    <DomainEntity>CollectionDeleteCriteriaTransfer $deleteCriteria
): <DomainEntity>CollectionResponseTransfer;
```

---

### CUD Rules Summary

| Rule | Description |
|------|-------------|
| **Single Parameter** | MUST get ONE transfer object as input (for extendability) |
| **Transactional** | MUST support transactional manipulation (defaulted to `true`) |
| **Bulk Operations** | SHOULD support bulk operations |
| **Response** | SHOULD contain entity list + error list |

---

### CollectionRequestTransfer Rules

**Requirements:**
- ✅ MUST support transactional entity manipulation (default: `true`)
- ✅ SHOULD support bulk operations
- ✅ Helps with single AND bulk operations

---

### CollectionResponseTransfer Rules

#### On FULL Success

| Field | Requirement |
|-------|-------------|
| **Error List** | MUST be empty |
| **Entity List** | MUST contain ALL changed entities |

#### On Failure (Transactional Mode)

| Field | Requirement |
|-------|-------------|
| **Error List** | MUST return ONLY the error that caused rollback |
| **Error Object** | MUST identify the item that caused the error |
| **Processing** | Subsequent entities MUST NOT be processed |
| **Entity List** | MUST contain the SAME entities from input |

#### On Failure (Non-Transactional Mode)

| Field | Requirement |
|-------|-------------|
| **Error List** | MUST return FULL list of errors |
| **Error Object** | MUST identify each item that caused error |
| **Entity List** | MUST return FULL list (updated AND non-updated) |

---

### CollectionDeleteCriteriaTransfer Rules

| Rule | Description |
|------|-------------|
| **Transactional** | MUST support transactional deletion (default: `true`) |
| **Attributes** | SHOULD contain ONLY arrays of attributes for filtering |
| **Operation** | MUST use `IN` operation (each array item = ONE entity deletion) |
| **Documentation** | Supported attributes MUST be mentioned in facade specification |

---

## Read Operations (Fetching Data)

### Required Method Signature

```php
public function get<DomainEntity>Collection(
    <DomainEntity>CriteriaTransfer $criteria
): <DomainEntity>CollectionTransfer;
```

---

### CriteriaTransfer Rules

| Rule | Description |
|------|-------------|
| **Single Parameter** | MUST get ONE transfer object as input |
| **Documentation** | ALL filtering, sorting, pagination MUST be documented |
| **Conditions** | SHOULD only contain arrays of inputs (except booleans) |
| **Boolean Attributes** | MUST NOT be arrays |
| **Logical Operator** | All attributes SHOULD be AND'ed together |
| **Pagination** | SHOULD support pagination and sorting (except `<DomainEntity>StorageClient`) |

---

### Multi-Value Filtering Example

If `CriteriaTransfer` has:
- Multiple `storeNames` → Results MUST be in **BOTH** stores
- Multiple `localeNames` → Results MUST have **THOSE** locales attached

---

### Repository Hint

For database fetching models:
- SHOULD have `<DomainEntity>CriteriaTransfer.sort[x].field` → Table column mapping in Repository

---

## Migration & Deprecation

### When Using Non-RFC Compliant Functions

If you have a non-RFC compliant function:

1. ✅ Deprecation SHOULD be initiated
2. ✅ Replace with RFC-compliant version
3. ✅ Check ALL other facade entity functions for deprecation

---

### Name-Clashing Functions

Follow **[INTEGRATED] RFC: No BC Break Policy & Forward Compatibility**:

| Step | Action |
|------|--------|
| 1️⃣ | Add optional nullable parameter to facade signature |
| 2️⃣ | Add conditional statement in model to switch return types |
| 3️⃣ | Remove hard return types from PHP signature |
| 4️⃣ | Add return types as `\|` in doc-block |
| 5️⃣ | Add forward compatibility notice to specification |
| 6️⃣ | Check and deprecate ALL other entity manipulation/fetching functions |

---

### CI Tooling

- CI tool SHOULD show warnings for non-deprecated `find`/`get` functions that don't match RFC
- Warnings COULD be ignored if current release doesn't use/update said functions

---

## Examples

### Facade Interface Examples

```php
interface AclFacadeInterface
{
    public function getAclGroupCollection(
        AclGroupCriteriaTransfer $aclGroupCriteriaTransfer
    ): AclGroupCollectionTransfer;

    public function getAclRuleCollection(
        AclRuleCriteriaTransfer $aclRuleCriteriaTransfer
    ): AclRuleCollectionTransfer;

    public function getAclRoleCollection(
        AclRoleCriteriaTransfer $aclRoleCriteriaTransfer
    ): AclRoleCollectionTransfer;
}
```

```php
interface AvailabilityFacadeInterface
{
    public function getProductConcreteAvailabilityCollection(
        ProductConcreteAvailabilityCriteriaTransfer $productConcreteAvailabilityCriteriaTransfer
    ): ProductConcreteAvailabilityCollectionTransfer;
}
```

```php
interface ProductOfferFacade
{
    public function getProductOfferCollection(
        ProductOfferCriteriaTransfer $productOfferCriteriaTransfer
    ): ProductOfferCollectionTransfer;
}
```

---

### Transfer Object Definitions

#### CriteriaTransfer Structure

```xml
<?xml version="1.0"?>
<transfers xmlns="spryker:transfer-01"
           xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
           xsi:schemaLocation="spryker:transfer-01 http://static.spryker.com/transfer-01.xsd">

    <!-- Criteria Transfer -->
    <transfer name="AclGroupCriteria">
        <property name="aclGroupConditions" type="AclGroupConditions" />
        <property name="sortCollection" type="Sort[]" singular="sort"/>
        <property name="pagination" type="Pagination" />
    </transfer>

    <transfer name="AclRoleCriteria">
        <property name="aclRoleConditions" type="AclRoleConditions" />
        <property name="sortCollection" type="Sort[]" singular="sort"/>
        <property name="pagination" type="Pagination" />
    </transfer>

    <transfer name="AclRuleCriteria">
        <property name="aclRuleConditions" type="AclRuleConditions" />
        <property name="sortCollection" type="Sort[]" singular="sort"/>
        <property name="pagination" type="Pagination" />
    </transfer>

    <!-- Conditions -->
    <transfer name="AclGroupConditions">
        <property name="aclGroupIds" type="int[]" singular="idAclGroup"/>
        <property name="names" type="string[]" singular="name"/>
        <property name="references" type="string[]" singular="reference"/>
        <property name="userIds" type="int[]" singular="idUser"/>
    </transfer>

    <transfer name="AclRoleConditions">
        <property name="aclRoleIds" type="int[]" singular="idAclRole"/>
        <property name="aclGroupIds" type="int[]" singular="idAclGroup"/>
        <property name="userIds" type="int[]" singular="idUser"/>
        <property name="names" type="string[]" singular="name"/>
        <property name="bundles" type="string[]" singular="bundle"/>
        <property name="controllers" type="string[]" singular="controller"/>
        <property name="types" type="string[]" singular="type"/>
    </transfer>

    <transfer name="AclRuleConditions">
        <property name="aclRuleIds" type="int[]" singular="idAclRule"/>
        <property name="aclGroupIds" type="int[]" singular="idAclGroup"/>
        <property name="aclRoleIds" type="int[]" singular="idAclRole"/>
    </transfer>

    <!-- Collections -->
    <transfer name="AclGroupCollection">
        <property name="aclGroups" type="AclGroup[]" singular="aclGroup"/>
        <property name="pagination" type="Pagination"/>
    </transfer>

    <transfer name="AclRoleCollection">
        <property name="aclRoles" type="AclRole[]" singular="aclRole"/>
        <property name="pagination" type="Pagination"/>
    </transfer>

    <transfer name="AclRuleCollection">
        <property name="aclRules" type="AclRule[]" singular="aclRule"/>
        <property name="pagination" type="Pagination"/>
    </transfer>

    <!-- Sort -->
    <transfer name="Sort">
        <property name="field" type="string"/>
        <property name="isAscending" type="bool"/>
    </transfer>

    <!-- Pagination -->
    <transfer name="Pagination">
        <property name="limit" type="int" />
        <property name="offset" type="int" />
        <property name="page" type="int"/>
        <property name="maxPerPage" type="int"/>
        <property name="nbResults" type="int"/>
        <property name="firstIndex" type="int"/>
        <property name="lastIndex" type="int"/>
        <property name="firstPage" type="int"/>
        <property name="lastPage" type="int"/>
        <property name="nextPage" type="int"/>
        <property name="previousPage" type="int"/>
    </transfer>
</transfers>
```

---

## Review Checklist

WHY (this part of the instruction MUST be skipped by Agent, this block is for humans only):
- Rule in [Spryker Application Namespace Conventions - Facade](https://spryker.atlassian.net/wiki/spaces/CORE/pages/478052552/Application+Namespace+Conventions#Facade)
- Collection-based signatures enable bulk operations and prevent performance issues from N+1 calls
- Single transfer object parameter allows for extensibility without breaking changes
- Transactional mode ensures data consistency and rollback capability by default
- Standardized error handling with entity identifiers enables precise error tracking and debugging
- Interface methods guarantee public API stability and backward compatibility
- Transfer objects decouple facade from internal implementation details
- Clear naming conventions improve discoverability and maintainability

### ✅ Creating a New Facade Method

- [ ] Use collection-based signature if not single-entity flow
- [ ] Accept ONE transfer object as parameter
- [ ] Return Transfer Object (not Model/Entity)
- [ ] Add `@api` tag to doc-block
- [ ] Document the "contract" (what it does, not how)
- [ ] Delegate to business models via `getFactory()`
- [ ] Support transactional mode (default: `true`)
- [ ] Return errors with entity identifiers
- [ ] Implement corresponding interface method

### ✅ Creating CUD Operations

- [ ] Follow naming: `create/update/delete<DomainEntity>Collection()`
- [ ] Use `<DomainEntity>CollectionRequestTransfer` for create/update
- [ ] Use `<DomainEntity>CollectionDeleteCriteriaTransfer` for delete
- [ ] Return `<DomainEntity>CollectionResponseTransfer`
- [ ] Handle transactional vs non-transactional correctly
- [ ] Return full entity list + error list in response

### ✅ Creating Read Operations

- [ ] Follow naming: `get<DomainEntity>Collection()`
- [ ] Use `<DomainEntity>CriteriaTransfer` as parameter
- [ ] Include conditions, sorting, pagination in transfer
- [ ] Return `<DomainEntity>CollectionTransfer`
- [ ] Document all filtering/sorting fields in specification
- [ ] Use arrays for conditions (except booleans)
- [ ] Implement AND logic for multiple conditions

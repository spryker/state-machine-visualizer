# PRD Examples and Common Mistakes

This document provides complete PRD examples and anti-patterns to avoid.

**See [SKILL.md](SKILL.md) for the main PRD creation skill.**

---

## Common Mistakes

| Mistake | Why It's Wrong | Fix |
|---------|----------------|-----|
| Writing complete PRD in one pass | Skips user validation at checkpoints | Use interactive workflow, get approval at each phase |
| "Implementation" in user stories | User stories describe WHAT, not HOW | Remove technical details, focus on user value |
| Vague acceptance criteria | Not testable or measurable | Use Gherkin format with specific values |
| Missing quality gates | No clear definition of done | Add specific commands that must pass |
| Skipping Background section | No context for WHY feature exists | Explain problem, business impact, user needs |
| Goals without metrics | Can't measure success | Every goal must have measurable KPI |
| No out-of-scope section | Scope creep inevitable | Explicitly state what won't be built |
| Technical jargon in user stories | Not user-centric | Write from user perspective |
| Multiple behaviors per scenario | Scenarios not focused | Split into one scenario per behavior |
| No storage location specified | PRD gets lost | Always specify where to save PRD file |

## Red Flags - STOP and Revise

If you're thinking any of these thoughts, STOP:

- "I'll write the whole PRD and show the user" → NO. Interactive checkpoints required.
- "This acceptance criterion is obvious" → NO. Use Gherkin format with quantified outcomes.
- "Goals are clear enough" → NO. Every goal needs measurable KPI.
- "I'll skip the quality gates" → NO. They're mandatory for clarity.
- "Let me include implementation details" → NO. PRDs define WHAT and WHY, not HOW.
- "One big user story covers it all" → NO. Break into focused user stories.
- "Background section seems redundant" → NO. It provides critical context.
- "I can batch these questions" → NO. Ask questions incrementally, get approval at checkpoints.

## Real-World Impact of Poor PRDs

**Impact of skipping interactive workflow:**
- Feature built doesn't match user's actual needs (wasted effort)
- Misaligned goals lead to wrong success metrics
- Missing context causes implementation to miss the point

**Impact of vague acceptance criteria:**
- AI generates incomplete implementation plan
- Tests don't cover actual requirements
- "Done" is subjective, causing endless revisions

**Impact of missing quality gates:**
- No clear completion criteria
- Implementation phase has no exit conditions
- Review cycles multiply due to ambiguity

## Complete Example PRD

```markdown
# Product Requirement Document: Multi-Currency Checkout

## Background

**Problem:** EU customers abandon checkout 40% more often than US customers due to unfamiliar USD pricing and unclear conversion rates.

**Business Impact:**
- €2M annual revenue loss from abandoned EU checkouts
- 15% customer satisfaction drop in EU markets
- Competitive disadvantage (3 main competitors offer multi-currency)

**User Impact:**
- EU users forced to mentally convert USD to EUR
- Hidden conversion fees surprise users at bank statement
- Trust issues with unclear final costs

## Goals

1. **Reduce EU checkout abandonment** from 40% to ≤15% (measured via Google Analytics checkout funnel)
2. **Increase EU customer satisfaction** from 3.2 to ≥4.5 stars (post-purchase survey)
3. **Increase EU conversion rate** by 25% (baseline: 2.1% → target: 2.6%)
4. **Support 5 currencies** (EUR, GBP, USD, CHF, PLN) within 6 weeks of launch

## User Stories

### User Story 1: Currency Selection

**As a** EU customer
**I want to** select my preferred currency before checkout
**So that** I see familiar pricing without manual conversion

**Acceptance Criteria:**

Scenario: Select currency from cart page
  Given I am on the cart page with items priced in USD
  When I click the currency dropdown and select EUR
  Then all product prices convert to EUR within 500 milliseconds
  And the currency symbol changes from $ to €
  And the page does not reload

Scenario: Currency selection persists through checkout flow
  Given I have selected EUR as my currency on the cart page
  When I proceed to checkout and complete payment
  Then all prices throughout checkout remain in EUR
  And my final payment is charged in EUR

Scenario: Geolocation-based default currency
  Given I am accessing the site from Germany (IP geolocation)
  When I land on the homepage for the first time
  Then the default currency is automatically set to EUR
  And I see a notification "Prices shown in EUR based on your location"

**Priority:** Must Have

### User Story 2: Real-Time Exchange Rates

**As a** finance team member
**I want** exchange rates to update automatically
**So that** pricing remains accurate and competitive

**Acceptance Criteria:**

Scenario: Exchange rates update hourly
  Given exchange rates are fetched from ECB API
  When 60 minutes have elapsed since last update
  Then the system fetches new exchange rates automatically
  And prices for all currencies recalculate within 2 seconds

Scenario: Stale rate fallback
  Given the ECB API is unavailable
  When the system cannot fetch new rates after 3 retry attempts
  Then the system continues using rates from the last successful fetch
  And an alert is sent to the finance team via email

**Priority:** Must Have

### User Story 3: Currency Display Consistency

**As a** EU customer
**I want** currency formatting to match my locale
**So that** prices feel native and trustworthy

**Acceptance Criteria:**

Scenario: EUR formatting for German users
  Given I have selected EUR as my currency
  And my browser locale is de-DE
  When I view product prices
  Then prices display as "1.234,56 €" (German format: period for thousands, comma for decimals)

Scenario: GBP formatting for UK users
  Given I have selected GBP as my currency
  And my browser locale is en-GB
  When I view product prices
  Then prices display as "£1,234.56" (UK format: comma for thousands, period for decimals)

**Priority:** Should Have

## Non-functional Requirements

### Performance
- Currency conversion calculation: <50ms per operation
- Exchange rates cached with 1-hour TTL
- Currency selector loads within 200ms
- Zero impact on page load time for single-currency users

### Reliability
- Exchange rate API: 99.9% uptime target
- Fallback to last-known rates if API fails
- Graceful degradation: USD fallback if user's currency unavailable

### Security
- Exchange rates signed and verified to prevent tampering
- Currency selection stored in session only (not cookies)
- PCI compliance maintained for all currencies

### Scalability
- Support 1M currency conversions per day
- Add new currency in <2 hours without deployment

## Success Metrics

**Primary Metrics:**
- EU checkout abandonment rate ≤15% (current: 40%)
- EU customer satisfaction ≥4.5 stars (current: 3.2)
- EU conversion rate +25% (2.1% → 2.6%)

**Secondary Metrics:**
- Average order value (AOV) increase: +10% in EU markets
- Customer support tickets about pricing: -50%
- Exchange rate API uptime: ≥99.9%

**Measurement Tools:**
- Google Analytics (checkout funnel, conversion)
- Post-purchase survey (satisfaction)
- Zendesk (support tickets)
- Internal monitoring (API uptime)

## Out of Scope

**NOT included in this PRD:**
- Cryptocurrency support (BTC, ETH, etc.)
- Dynamic pricing based on currency (price optimization)
- Customer-specific pricing or discounts
- B2B multi-currency invoicing
- Offline currency conversion (mobile app)
- Historical exchange rate display

## Dependencies

### External
- **ECB API** (European Central Bank) - Required for EUR exchange rates
- **Currency Layer API** - Backup exchange rate provider
- **Stripe Payment Gateway** - Must support multi-currency transactions

### Internal
- **Cart Module** - Must pass currency to checkout
- **Payment Module** - Must accept currency parameter
- **Customer Module** - Store preferred currency in customer profile (future enhancement)

## Quality Gates

**These commands must pass for every user story:**

```bash
# Static analysis
docker/sdk cli vendor/bin/phpstan analyze

# Code style
docker/sdk cli vendor/bin/phpcs --standard=ruleset.xml

# Unit tests
docker/sdk testing codecept run -c codeception.yml Unit

# Functional tests
docker/sdk testing codecept run -c codeception.yml Functional
```

**Additional validation:**
- Manual QA in all 5 supported currencies
- Cross-browser testing (Chrome, Firefox, Safari, Edge)
- Mobile responsiveness check
- Exchange rate accuracy verification (compare with xe.com)

## Tasks

**Development tasks** (auto-generated from user stories):
1. Create currency selection dropdown UI component
2. Implement currency conversion service
3. Integrate ECB API for exchange rates
4. Add currency persistence to session
5. Update all price display templates
6. Create Codeception tests for currency scenarios

**Launch tasks:**
1. Create currency selection documentation for users
2. Train customer support on multi-currency checkout
3. Set up monitoring for exchange rate API
4. Create runbook for exchange rate API failures

## Priority Breakdown (MoSCoW)

**Must Have:**
- User Story 1: Currency Selection
- User Story 2: Real-Time Exchange Rates
- EUR, GBP, USD support

**Should Have:**
- User Story 3: Currency Display Consistency
- CHF, PLN support
- Geolocation-based defaults

**Could Have:**
- Currency preference saved to customer profile
- Currency comparison tool
- Historical rate display

**Won't Have:**
- Cryptocurrency support
- Dynamic pricing
- Offline conversion

## Storage Location

```
resources/plan/PRD/Features/MultiCurrency/multi-currency-checkout.prd.md
```
```

This example demonstrates:
- ✅ Complete Background with problem, business impact, user impact
- ✅ Measurable Goals with KPIs
- ✅ User Stories with Gherkin acceptance criteria
- ✅ Quantified Non-functional Requirements
- ✅ Clear Success Metrics with measurement tools
- ✅ Explicit Out of Scope section
- ✅ Dependencies listed
- ✅ Quality Gates with specific commands
- ✅ MoSCoW prioritization
- ✅ Storage location specified

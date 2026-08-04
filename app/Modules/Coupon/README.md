# Coupon Module

## Responsibility

Owns discount rules: coupon codes, promotions, eligibility rules, and
discount calculation.

## Boundaries

- Does **not** own cart or order state — it is asked "what discount applies
  to X" and returns an answer; it does not mutate `Cart`/`Order` directly.
- Does **not** own payment processing.

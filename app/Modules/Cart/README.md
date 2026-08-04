# Cart Module

## Responsibility

Owns the pre-checkout basket: adding/removing items, quantities, and
transient cart state for a user or guest session.

## Boundaries

- Does **not** own the finalized order (see `Order`) — a cart is converted
  into an order, it does not become one in place.
- Does **not** calculate final pricing/discounts (see `Coupon`) or shipping
  (see `Shipping`) beyond referencing their computed results.

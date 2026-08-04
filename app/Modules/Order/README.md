# Order Module

## Responsibility

Owns the order lifecycle: order creation, order lines, status transitions,
and order history, once a cart has been converted into a commitment to buy.

## Boundaries

- Does **not** own the pre-checkout basket (see `Cart`).
- Does **not** process payments directly (see `Payment`) or compute shipping
  cost (see `Shipping`) — it coordinates with them via events/contracts, not
  by depending on their internals.
- Does **not** own product or stock data — it references `Catalog`/`Inventory`
  by ID at the time of order.

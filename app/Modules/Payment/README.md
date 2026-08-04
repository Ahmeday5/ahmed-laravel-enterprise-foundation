# Payment Module

## Responsibility

Owns payment processing: gateway integration, transactions, refunds, and
payment status, for a given order.

## Boundaries

- Does **not** own order state itself — it reports payment outcomes via
  events that `Order` listens to; it does not change order status directly.
- Does **not** own invoicing/accounting concerns beyond recording the
  transaction.

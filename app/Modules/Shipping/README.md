# Shipping Module

## Responsibility

Owns fulfillment: shipping methods, rate calculation, carriers, and shipment
tracking for an order.

## Boundaries

- Does **not** own order state — it reports shipment status via
  events/contracts; `Order` decides what that means for the order lifecycle.
- Does **not** own inventory allocation (see `Inventory`).

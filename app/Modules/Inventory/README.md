# Inventory Module

## Responsibility

Owns stock: quantities, warehouses/locations, reservations, and stock
movements for items defined in `Catalog`.

## Boundaries

- Does **not** define what a product *is* (see `Catalog`).
- Does **not** decide pricing or shipping — only "how much is available and
  where."
- Exposes stock-check/reserve operations that `Order`/`Cart` call into; it
  does not reach into those modules itself.

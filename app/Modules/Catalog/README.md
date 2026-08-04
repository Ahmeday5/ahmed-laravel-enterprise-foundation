# Catalog Module

## Responsibility

Owns product data: products, categories, attributes, variants — the sellable
"what," independent of stock levels or pricing rules.

## Boundaries

- Does **not** own stock/quantity (see `Inventory`).
- Does **not** own pricing/discount logic (see `Coupon`).
- Does **not** own cart or order line items — those modules reference a
  catalog item by ID/SKU.

# Review Module

## Responsibility

Owns customer feedback: product/order reviews, ratings, and moderation
state.

## Boundaries

- Does **not** own the product or order being reviewed — it references them
  by ID.
- Does **not** affect catalog display logic directly; `Catalog` may query
  aggregate ratings via a contract, but computation lives here.

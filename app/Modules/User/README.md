# User Module

## Responsibility

Owns identity: the `User` model, authentication-adjacent concerns (profile data,
account state), and anything another module needs to know about "who is acting."

## Boundaries

- Does **not** own permissions/roles logic (that is Spatie Permission, wired at
  the application level, not duplicated here).
- Does **not** own orders, carts, or payments — those modules reference a user
  by ID, they do not reach into this module's internals.
- Other modules may depend on `User` (e.g. `Order` belongs to a `User`), but
  `User` must never depend on another module.

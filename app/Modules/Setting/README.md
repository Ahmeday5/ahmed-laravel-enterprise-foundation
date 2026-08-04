# Setting Module

## Responsibility

Owns application/tenant-level configurable settings that are data (stored,
editable at runtime) rather than static `config/*.php` values.

## Boundaries

- Does **not** replace Laravel's `config/` files — env-driven, deploy-time
  configuration stays there. This module is for settings a user/admin can
  change at runtime without a deploy.
- Does **not** own module-specific business rules — it stores key/value or
  structured settings that other modules read.

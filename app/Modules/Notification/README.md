# Notification Module

## Responsibility

Owns outbound communication: notification templates, delivery channels, and
dispatch orchestration triggered by domain events from other modules.

## Boundaries

- Does **not** decide business logic for *when* to notify — other modules
  fire events; this module listens and delivers.
- Does **not** own user contact preferences beyond what's needed to deliver
  (ownership of the user record stays in `User`).

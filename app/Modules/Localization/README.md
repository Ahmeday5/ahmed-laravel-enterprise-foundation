# Localization Module

## Responsibility

Owns translation and locale-dependent data: languages, currencies, regions,
and translated content for other modules' models where applicable.

## Boundaries

- Does **not** own the entities being translated (e.g. it does not define
  what a product is) — it provides the mechanism, `Catalog` etc. opt in.
- Framework-level locale config (`config/app.php`) stays framework-level;
  this module is for domain-level localization concerns.

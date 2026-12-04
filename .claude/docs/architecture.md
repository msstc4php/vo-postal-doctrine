# Architecture

Two independent branches, no shared code (`deptrac.yaml`: `Orm` and `Odm` have no rules, so neither may see the other;
`tools/check-autoload-isolation.php` and the CI jobs `orm-without-odm` / `odm-without-orm` prove it).

- `Orm\TypeRegistrar` / `Odm\TypeRegistrar`: `registerAll()` (idempotent) and `types()`; empty until Task 9 adds the
  types.

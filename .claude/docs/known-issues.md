# Known issues

- Release order: vo-postal `v0.1.0` must be pushed and tagged first; until then CI cannot resolve `^0.1`.
- `composer-local.json` and lock files are gitignored; never commit them.
- PHPStan 2.4+ breaks Rector 2.x on files that touch DBAL classes; `composer-ci.json` carries `"conflict":
  {"phpstan/phpstan": ">=2.4"}` until Rector ships a fix.
- ODM round trips skip without MongoDB; CI runs them against `mongo:7`.
- `tests/Integration/.gitkeep` is committed because `phpunit.xml.dist` names the directory.
- `masked()` is not applied on storage: the address column holds the full payload (lines included). Documented in the
  README; mask in logs, not in the DB.
- `PostalAddress::masked()` hides lines and the dependent locality but keeps locality and administrative area, so a
  masking assertion must use text that only appears in a line (the integration test uses distinct letters).
- Under PHPStan 2.3.7 a `try`/`catch (InvalidArgumentException)` around `Type::convertToDatabaseValue()` is reported as
  a dead catch; tests use `expectException()` instead.

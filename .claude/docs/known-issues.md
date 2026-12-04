# Known issues

- Release order: vo-postal `v0.1.0` must be pushed and tagged first; until then CI cannot resolve `^0.1`.
- `composer-local.json` and lock files are gitignored; never commit them.
- PHPStan 2.4+ breaks Rector 2.x on files that touch DBAL classes; `composer-ci.json` carries `"conflict":
  {"phpstan/phpstan": ">=2.4"}` until Rector ships a fix.
- ODM round trips skip without MongoDB; CI runs them against `mongo:7`.
- `tests/Integration/.gitkeep` is committed because `phpunit.xml.dist` names the directory.

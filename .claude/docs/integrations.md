# Integrations

- `msstc4php/vo-postal ^0.1` (`dev-main as 0.1.0` in `composer-local.json`) and `msstc4php/vo-base-doctrine ^1.3`;
  `vo-base` comes in transitively. `doctrine/dbal` (ORM) or `doctrine/mongodb-odm` (ODM) is the application's.
- Release order: tag and push vo-postal `v0.1.0` before pushing or tagging this bridge; until then CI cannot resolve
  `^0.1`.
- Stored forms: string types `CC:code` (canonical national form); `postal_address` the `PostalAddressCodec` payload with
  `postalCode` as the national code without the prefix and `line2`..`line4` null when absent.

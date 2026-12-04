# Changelog

## [0.1.0] - 2026-12-04

### Added

- 12 ORM and 12 ODM types for `msstc4php/vo-postal` ^0.1: `postal_code` (abstract `PostalCode`, stored `CC:code`,
  hydrates the registry's class), ten national string types and `postal_address` (JSON text / sub-document through
  `PostalAddressCodec`). ORM string columns are `VARCHAR(MAX_LENGTH)` of the value object.
- `Orm\TypeRegistrar` and `Odm\TypeRegistrar` (`registerAll()`, `types()`).
- A contract test that fails when a public value object of vo-postal has no type.

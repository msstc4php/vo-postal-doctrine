# Conventions

- Type names `postal_<snake>`: `postal_code` for the abstract `PostalCode`, one per concrete per-country class, none for
  `SimplePostalCode`, and `postal_address` (JSON / array through the `PostalAddressCodec`).
- Tests carry the literal column length per type (`Samples::strings()`), so a changed `MAX_LENGTH` fails the type test.
- `ColumnLengthsFollowTheLibraryBoundsTest` reads the mapped class through `valueObjectClass()`, so `postal_code` is
  checked against `PostalCode::MAX_LENGTH`, not against its sample's class.
- `EveryPostalClassHasATypeTest` adds the abstract `PostalCode` to the discovered set by hand (discovery skips abstract
  classes); the count is 12.

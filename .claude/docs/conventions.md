# Conventions

- Type names `postal_<snake>`: `postal_code` for the abstract `PostalCode`, one per concrete per-country class, none for
  `SimplePostalCode`, and `postal_address` (JSON / array through the `PostalAddressCodec`).
- Tests carry the literal column length per type, so a changed `MAX_LENGTH` fails the type test.

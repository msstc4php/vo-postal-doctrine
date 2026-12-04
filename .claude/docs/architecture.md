# Architecture

Two independent branches, no shared code (`deptrac.yaml`: `Orm` and `Odm` have no rules, so neither may see the other;
`tools/check-autoload-isolation.php` and the CI jobs `orm-without-odm` / `odm-without-orm` prove it).

- `Orm\TypeRegistrar` / `Odm\TypeRegistrar`: `registerAll()` (idempotent) and `types()`; same 12 keys, same order.
- String types (`PostalCodeType` plus ten national ones) extend `AbstractStringVoType`; ORM ones override `columnLength()`
  with `<Class>::MAX_LENGTH`.
- `PostalAddressType` extends `AbstractJsonVoType` (ORM) / `AbstractArrayVoType` (ODM) with `new PostalAddressCodec()`.
- `PostalCodeType::valueObjectClass()` is the abstract `PostalCode`: write accepts any subclass, read goes through
  `PostalCode::from()`, which builds the registry's class.

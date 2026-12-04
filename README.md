# msstc4php/vo-postal-doctrine

Doctrine ORM (DBAL) and MongoDB ODM types for [`msstc4php/vo-postal`](https://github.com/msstc4php/vo-postal), built on
[`msstc4php/vo-base-doctrine`](https://github.com/msstc4php/vo-base-doctrine). PHP >= 8.4, no Symfony dependency.

**Status: 0.x.** Names and lengths are drafted to freeze at 1.0; see [Backward compatibility](#backward-compatibility).

12 types per branch: `postal_code` for the abstract `PostalCode`, one per national class (ten), and `postal_address`
for `PostalAddress`. `SimplePostalCode` gets no type: type the property `PostalCode` and the registry picks the class.

## Install

```bash
composer require msstc4php/vo-postal-doctrine:^0.1
```

Runtime requirements: `msstc4php/vo-postal ^0.1`, `msstc4php/vo-base-doctrine ^1.3`; `doctrine/dbal` (ORM) or
`doctrine/mongodb-odm` (ODM) is yours.

## Usage

Bare Doctrine: call `Orm\TypeRegistrar::registerAll()` (or `Odm\TypeRegistrar::registerAll()`) once at bootstrap.
Symfony: map `TypeRegistrar::types()` under `doctrine.dbal.types` (ORM) or the top-level `doctrine_mongodb.types` (ODM).

```php
use MSSTC4PHP\ValueObject\Postal\PostalAddress;
use MSSTC4PHP\ValueObject\Postal\PostalCode;

#[ORM\Column(type: 'postal_code')]
private PostalCode $postcode;

#[ORM\Column(type: 'postal_address', nullable: true)]
private ?PostalAddress $address = null;
```

## Type names and storage

`postal_code` stores `CC:code` (the ISO 3166-1 alpha-2 country, a colon, the canonical national form) and reads back the
class the registry builds for that country: `GB:EC1A 1BB` becomes a `Gb\Postcode`, `ZW:...` a `SimplePostalCode`. On
write it accepts any `PostalCode`. A national type (`postal_gb_postcode`, ...) accepts only its own class and refuses a
code of another country on read; use it when the column is known to hold one country.

The ORM column is `VARCHAR(n)`, `n` being the class's public `MAX_LENGTH` in characters. The ODM field is a BSON string
without a length. A stored value that no longer parses throws `InvalidPostalCodeException` on read, without echoing it.

`postal_address` is a JSON text column (ORM) or a sub-document (ODM) holding the `PostalAddressCodec` payload: `country`,
`postalCode` (the national code), `locality`, `line1` to `line4`, `dependentLocality`, `administrativeArea`. A payload
with an unknown key or a rule-breaking field is refused on read without echoing the value. Each field is at most 100
characters and the column is unbounded text, so multibyte text fits.

| Type name | Value object | Column length |
|---|---|---|
| `postal_code` | `PostalCode` (abstract; reads the country's class) | 15 |
| `postal_gb_postcode` | `Gb\Postcode` | 11 |
| `postal_us_zip_code` | `Us\ZipCode` | 13 |
| `postal_ca_postal_code` | `Ca\PostalCode` | 10 |
| `postal_nl_postcode` | `Nl\Postcode` | 10 |
| `postal_ie_eircode` | `Ie\Eircode` | 11 |
| `postal_kz_postal_code` | `Kz\PostalCode` | 10 |
| `postal_jp_postal_code` | `Jp\PostalCode` | 11 |
| `postal_br_cep` | `Br\Cep` | 12 |
| `postal_pl_kod_pocztowy` | `Pl\KodPocztowy` | 9 |
| `postal_se_postnummer` | `Se\Postnummer` | 9 |
| `postal_address` | `PostalAddress` | JSON text / sub-document |

## Storage is not masked

`PostalAddress::masked()` and `PostalCode::masked()` are for logs and screens. The database stores the full payload,
street lines included, because the value must hydrate back. Mask in logs, not in the DB; protect the column with the
database's own means (access control, encryption at rest).

## Backward compatibility

0.x: names and lengths may still change. Drafted for 1.0: the type names (`postal_*`) and ORM column lengths freeze for
1.x, a minor release never changes the SQL declaration, and a type for a new vo-postal national class comes in a minor
release. From vo-postal 1.0 on, a minor never refuses a value an earlier release accepted, so stored rows keep hydrating.

## License

MIT, see [`LICENSE`](LICENSE).

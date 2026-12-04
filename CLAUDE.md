# CLAUDE.md

Guidance for Claude Code in this repository. Deep references live under `.claude/docs/`.

## What this is

`msstc4php/vo-postal-doctrine`: Doctrine ORM and MongoDB ODM types for `msstc4php/vo-postal`. Built on the abstract
types of `msstc4php/vo-base-doctrine`. PHP >= 8.4. No Symfony dependency; `Orm` and `Odm` never see each other
(`deptrac.yaml`). Namespace `MSSTC4PHP\ValueObject\Postal\Doctrine\`. 12 types per branch: `postal_code`,
ten national string types, `postal_address`.

## Common commands

Local install against the sibling checkouts (`../vo-base`, `../vo-base-doctrine`, `../vo-postal`):
`COMPOSER=composer-local.json composer update --ignore-platform-req=php`. In CI the install is `composer-ci.json`.
`composer-local.json` is gitignored: copy `composer-ci.json`, add path repositories for the three siblings and require
them as `dev-main as 1.3.0` (vo-base-doctrine), `dev-main as 1.4.0` (vo-base) and `dev-main as 0.1.0` (vo-postal).

- `COMPOSER=composer-local.json make check`, `make test`, `make fix`.
- Infection (`--threads=8`, never `make infection`): `TMPDIR=$(mktemp -d) XDEBUG_MODE=coverage nice
  vendor/bin/infection --threads=8 --no-interaction --min-msi=75 --min-covered-msi=75`.
- The ODM integration tests need MongoDB (`MONGODB_URI`, default `mongodb://127.0.0.1:27017`) and skip themselves
  otherwise.

Never commit `composer-local.json` or a lock file.

## Adding a class of vo-postal

A new national `PostalCode` subclass: add `Orm\<Name>Type` (`NAME` `postal_<country>_<name>`, `valueObjectClass()`,
`columnLength()` returning `<Class>::MAX_LENGTH`) and `Odm\<Name>Type`, list both in the two `TypeRegistrar::TYPES` (same
order), add a `Samples::strings()` row with the literal length and the longest sample, and bump the counts in
`TypeRegistrarTest` and `EveryPostalClassHasATypeTest`. A new composite needs a codec in `Codecs::all()` and a
`Samples::composites()` row. `SimplePostalCode` stays without a type.

## Release order

Push and tag `vo-postal` `v0.1.0` first. This bridge requires `^0.1` at stable minimum-stability, so CI resolves only
after that tag exists.

## Standard

Tool configuration is byte-identical to the `php84` templates of `msstc4symfony/bundle-standard` (`v4.2.0`); CI's
`templates` job enforces it. Do not edit `.php-cs-fixer.dist.php`, `rector.php`, `phpstan*.neon`, `phpunit.xml.dist`,
`infection.json5`, `Makefile` or `.gitignore` here. The hex layout of that standard does not apply.

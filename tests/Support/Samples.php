<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Postal\Doctrine\Tests\Support;

use MSSTC4PHP\ValueObject\Contract\StringConvertible;
use MSSTC4PHP\ValueObject\Contract\ValueObject;
use MSSTC4PHP\ValueObject\I18n\CountryCode;
use MSSTC4PHP\ValueObject\Postal\PostalAddress;
use MSSTC4PHP\ValueObject\Postal\PostalCode;
use MSSTC4PHP\ValueObject\Postal\SimplePostalCode;

/**
 * Per string type: the name, a canonical sample, the column length as a literal, a stored value that must be refused,
 * and a value at the longest stored form (its length in characters is the column length).
 *
 * Contains public sector information licensed under the Open Government Licence v3.0
 * (the postcode `EC1A 1BB` is from the gov.uk ILR Specification Appendix C); other values are invented or (derived).
 */
final class Samples
{
    public const string BAD_STORED = 'zz9qq!';

    /**
     * @return iterable<string, array{non-empty-string, StringConvertible, positive-int, non-empty-string, StringConvertible}>
     */
    public static function strings(): iterable
    {
        yield 'postal code' => ['postal_code', PostalCode::of('EC1A 1BB', CountryCode::GB), 15, self::BAD_STORED, SimplePostalCode::from('ZW:ABC-DEF-GHIJ')];
        yield 'gb postcode' => ['postal_gb_postcode', PostalCode::of('EC1A 1BB', CountryCode::GB), 11, self::BAD_STORED, PostalCode::of('EC1A 1BB', CountryCode::GB)];
        yield 'us zip code' => ['postal_us_zip_code', PostalCode::of('123456789', CountryCode::US), 13, self::BAD_STORED, PostalCode::of('12345-6789', CountryCode::US)];
        yield 'ca postal code' => ['postal_ca_postal_code', PostalCode::of('A1A 1A1', CountryCode::CA), 10, self::BAD_STORED, PostalCode::of('A1A 1A1', CountryCode::CA)];
        yield 'nl postcode' => ['postal_nl_postcode', PostalCode::of('1234 AB', CountryCode::NL), 10, self::BAD_STORED, PostalCode::of('1234 AB', CountryCode::NL)];
        yield 'ie eircode' => ['postal_ie_eircode', PostalCode::of('A12 B3C4', CountryCode::IE), 11, self::BAD_STORED, PostalCode::of('A12 B3C4', CountryCode::IE)];
        yield 'kz postal code' => ['postal_kz_postal_code', PostalCode::of('A10B2C3', CountryCode::KZ), 10, self::BAD_STORED, PostalCode::of('A10B2C3', CountryCode::KZ)];
        yield 'jp postal code' => ['postal_jp_postal_code', PostalCode::of('1234567', CountryCode::JP), 11, self::BAD_STORED, PostalCode::of('123-4567', CountryCode::JP)];
        yield 'br cep' => ['postal_br_cep', PostalCode::of('12345678', CountryCode::BR), 12, self::BAD_STORED, PostalCode::of('12345-678', CountryCode::BR)];
        yield 'pl kod pocztowy' => ['postal_pl_kod_pocztowy', PostalCode::of('12345', CountryCode::PL), 9, self::BAD_STORED, PostalCode::of('12-345', CountryCode::PL)];
        yield 'se postnummer' => ['postal_se_postnummer', PostalCode::of('98765', CountryCode::SE), 9, self::BAD_STORED, PostalCode::of('987 65', CountryCode::SE)];
    }

    /**
     * @return iterable<string, array{'postal_address', ValueObject, array<string, string|null>}>
     */
    public static function composites(): iterable
    {
        yield 'full address' => [
            'postal_address',
            PostalAddress::of(CountryCode::GB, 'London', ['10 Example Street', 'Flat 2'], 'EC1A 1BB', 'Westminster', 'Greater London'),
            [
                'country' => 'GB',
                'postalCode' => 'EC1A 1BB',
                'locality' => 'London',
                'line1' => '10 Example Street',
                'line2' => 'Flat 2',
                'line3' => null,
                'line4' => null,
                'dependentLocality' => 'Westminster',
                'administrativeArea' => 'Greater London',
            ],
        ];
        yield 'no postal code, four lines' => [
            'postal_address',
            PostalAddress::of(CountryCode::AE, 'Dubai', ['a', 'b', 'c', 'd']),
            [
                'country' => 'AE',
                'postalCode' => null,
                'locality' => 'Dubai',
                'line1' => 'a',
                'line2' => 'b',
                'line3' => 'c',
                'line4' => 'd',
                'dependentLocality' => null,
                'administrativeArea' => null,
            ],
        ];
    }

    /**
     * @return iterable<string, array{non-empty-string}>
     */
    public static function stringNames(): iterable
    {
        foreach (self::strings() as $label => [$name]) {
            yield $label => [$name];
        }
    }

    /**
     * @return iterable<string, array{non-empty-string, StringConvertible}>
     */
    public static function stringPairs(): iterable
    {
        foreach (self::strings() as $label => [$name, $vo]) {
            yield $label => [$name, $vo];
        }
    }

    /**
     * @return iterable<string, array{non-empty-string, StringConvertible, positive-int}>
     */
    public static function stringLengths(): iterable
    {
        foreach (self::strings() as $label => [$name, , $length, , $longest]) {
            yield $label => [$name, $longest, $length];
        }
    }

    /**
     * @return iterable<string, array{non-empty-string, non-empty-string}>
     */
    public static function stringInvalids(): iterable
    {
        foreach (self::strings() as $label => [$name, , , $invalid]) {
            yield $label => [$name, $invalid];
        }
    }

    /**
     * @return iterable<string, array{non-empty-string}>
     */
    public static function compositeNames(): iterable
    {
        foreach (self::composites() as $label => [$name]) {
            yield $label => [$name];
        }
    }
}

<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Postal\Doctrine\Odm;

use Doctrine\ODM\MongoDB\Types\Type;

/**
 * Registers every postal value-object type. Call once at bootstrap for bare Doctrine; under Symfony map
 * {@see types()} under `doctrine_mongodb.types` instead. Registration is idempotent, so it is safe in long-running
 * workers.
 */
final class TypeRegistrar
{
    /**
     * @var array<non-empty-string, class-string<Type>>
     */
    private const array TYPES = [
        PostalCodeType::NAME => PostalCodeType::class,
        GbPostcodeType::NAME => GbPostcodeType::class,
        UsZipCodeType::NAME => UsZipCodeType::class,
        CaPostalCodeType::NAME => CaPostalCodeType::class,
        NlPostcodeType::NAME => NlPostcodeType::class,
        IeEircodeType::NAME => IeEircodeType::class,
        KzPostalCodeType::NAME => KzPostalCodeType::class,
        JpPostalCodeType::NAME => JpPostalCodeType::class,
        BrCepType::NAME => BrCepType::class,
        PlKodPocztowyType::NAME => PlKodPocztowyType::class,
        SePostnummerType::NAME => SePostnummerType::class,
        PostalAddressType::NAME => PostalAddressType::class,
    ];

    public static function registerAll(): void
    {
        foreach (self::types() as $name => $class) {
            if (!Type::hasType($name)) {
                Type::addType($name, $class);
            }
        }
    }

    /**
     * @return array<non-empty-string, class-string<Type>>
     */
    public static function types(): array
    {
        return self::TYPES;
    }
}

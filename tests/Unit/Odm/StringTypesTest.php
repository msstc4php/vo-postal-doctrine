<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Postal\Doctrine\Tests\Unit\Odm;

use Doctrine\ODM\MongoDB\Types\Type;
use InvalidArgumentException;
use MSSTC4PHP\ValueObject\Contract\StringConvertible;
use MSSTC4PHP\ValueObject\Exception\InvalidValueObjectException;
use MSSTC4PHP\ValueObject\Identity\EmailAddress;
use MSSTC4PHP\ValueObject\Postal\Br\Cep;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Odm\BrCepType;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Odm\CaPostalCodeType;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Odm\GbPostcodeType;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Odm\IeEircodeType;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Odm\JpPostalCodeType;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Odm\KzPostalCodeType;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Odm\NlPostcodeType;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Odm\PlKodPocztowyType;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Odm\PostalCodeType;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Odm\SePostnummerType;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Odm\TypeRegistrar;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Odm\UsZipCodeType;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Tests\Support\Samples;
use MSSTC4PHP\ValueObject\Postal\Exception\InvalidPostalCodeException;
use MSSTC4PHP\ValueObject\Postal\Gb\Postcode;
use MSSTC4PHP\ValueObject\Postal\PostalCode;
use MSSTC4PHP\ValueObject\Postal\Se\Postnummer;
use Override;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProviderExternal;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;

#[CoversClass(PostalCodeType::class)]
#[CoversClass(GbPostcodeType::class)]
#[CoversClass(UsZipCodeType::class)]
#[CoversClass(CaPostalCodeType::class)]
#[CoversClass(NlPostcodeType::class)]
#[CoversClass(IeEircodeType::class)]
#[CoversClass(KzPostalCodeType::class)]
#[CoversClass(JpPostalCodeType::class)]
#[CoversClass(BrCepType::class)]
#[CoversClass(PlKodPocztowyType::class)]
#[CoversClass(SePostnummerType::class)]
#[UsesClass(TypeRegistrar::class)]
final class StringTypesTest extends TestCase
{
    #[Override]
    protected function setUp(): void
    {
        TypeRegistrar::registerAll();
    }

    #[DataProviderExternal(Samples::class, 'stringPairs')]
    public function testRoundTripsTheCanonicalForm(string $name, StringConvertible $vo): void
    {
        $type = Type::getType($name);

        $stored = $type->convertToDatabaseValue($vo);
        self::assertSame((string) $vo, $stored);

        $restored = $type->convertToPHPValue($stored);
        self::assertInstanceOf($vo::class, $restored);
        self::assertSame((string) $vo, (string) $restored);
    }

    #[DataProviderExternal(Samples::class, 'stringNames')]
    public function testNullRoundTrips(string $name): void
    {
        $type = Type::getType($name);

        self::assertNull($type->convertToDatabaseValue(null));
        self::assertNull($type->convertToPHPValue(null));
    }

    #[DataProviderExternal(Samples::class, 'stringInvalids')]
    public function testInvalidStoredValueThrowsWithoutEchoingIt(string $name, string $invalid): void
    {
        try {
            Type::getType($name)->convertToPHPValue($invalid);
            self::fail('An invalid stored value was accepted.');
        } catch (InvalidValueObjectException $exception) {
            self::assertInstanceOf(InvalidPostalCodeException::class, $exception);
            self::assertStringNotContainsString($invalid, $exception->getMessage());
        }
    }

    public function testThePostalCodeTypeReadsTheRegistryClassOfTheCountry(): void
    {
        $restored = Type::getType(PostalCodeType::NAME)->convertToPHPValue('GB:EC1A 1BB');

        self::assertInstanceOf(Postcode::class, $restored);
        self::assertSame('GB:EC1A 1BB', (string) $restored);
    }

    public function testTheNationalTypeRefusesAnotherCountryOnRead(): void
    {
        $this->expectException(InvalidPostalCodeException::class);

        Type::getType(GbPostcodeType::NAME)->convertToPHPValue('SE:987 65');
    }

    #[DataProviderExternal(Samples::class, 'stringPairs')]
    public function testRefusesAValueObjectOfAnotherClassOnWrite(string $name, StringConvertible $vo): void
    {
        $type = Type::getType($name);
        $expected = new ReflectionMethod($type, 'valueObjectClass')->invoke($type);
        $foreign = $name === PostalCodeType::NAME
            ? EmailAddress::from('a@example.com')
            : ($vo instanceof Cep ? Postnummer::from('SE:987 65') : Cep::from('BR:12345-678'));

        self::assertIsString($expected);
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(\sprintf('Expected %s, got %s.', $expected, $foreign::class));

        $type->convertToDatabaseValue($foreign);
    }

    #[DataProviderExternal(Samples::class, 'stringNames')]
    public function testRefusesAPlainStringOnWrite(string $name): void
    {
        $this->expectException(InvalidArgumentException::class);

        Type::getType($name)->convertToDatabaseValue('GB:EC1A 1BB');
    }

    #[DataProviderExternal(Samples::class, 'stringNames')]
    public function testRefusesANonStringStoredValue(string $name): void
    {
        $this->expectException(InvalidArgumentException::class);

        Type::getType($name)->convertToPHPValue(123);
    }

    public function testThePostalCodeTypeAcceptsAnyCountrysClass(): void
    {
        $type = Type::getType(PostalCodeType::NAME);

        self::assertSame('SE:987 65', $type->convertToDatabaseValue(PostalCode::from('SE:987 65')));
    }
}

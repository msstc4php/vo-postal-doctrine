<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Postal\Doctrine\Tests\Unit\Orm;

use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\Type;
use InvalidArgumentException;
use MSSTC4PHP\ValueObject\Contract\StringConvertible;
use MSSTC4PHP\ValueObject\Exception\InvalidValueObjectException;
use MSSTC4PHP\ValueObject\Identity\EmailAddress;
use MSSTC4PHP\ValueObject\Postal\Br\Cep;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Orm\BrCepType;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Orm\CaPostalCodeType;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Orm\GbPostcodeType;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Orm\IeEircodeType;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Orm\JpPostalCodeType;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Orm\KzPostalCodeType;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Orm\NlPostcodeType;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Orm\PlKodPocztowyType;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Orm\PostalCodeType;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Orm\SePostnummerType;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Orm\TypeRegistrar;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Orm\UsZipCodeType;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Tests\Support\Samples;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Tests\Support\Sqlite;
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
    private AbstractPlatform $platform;

    #[Override]
    protected function setUp(): void
    {
        TypeRegistrar::registerAll();
        $this->platform = Sqlite::platform();
    }

    #[DataProviderExternal(Samples::class, 'stringPairs')]
    public function testRoundTripsTheCanonicalForm(string $name, StringConvertible $vo): void
    {
        $type = Type::getType($name);

        $stored = $type->convertToDatabaseValue($vo, $this->platform);
        self::assertSame((string) $vo, $stored);

        $restored = $type->convertToPHPValue($stored, $this->platform);
        self::assertInstanceOf($vo::class, $restored);
        self::assertSame((string) $vo, (string) $restored);
    }

    #[DataProviderExternal(Samples::class, 'stringLengths')]
    public function testColumnLengthIsTheCharacterLengthOfTheLongestForm(string $name, StringConvertible $vo, int $length): void
    {
        self::assertSame(
            \sprintf('VARCHAR(%d)', $length),
            Type::getType($name)->getSQLDeclaration([], $this->platform),
        );
        self::assertSame($length, \mb_strlen((string) $vo));
        self::assertSame($length, \constant($vo::class . '::MAX_LENGTH'));
    }

    #[DataProviderExternal(Samples::class, 'stringNames')]
    public function testNullRoundTrips(string $name): void
    {
        $type = Type::getType($name);

        self::assertNull($type->convertToDatabaseValue(null, $this->platform));
        self::assertNull($type->convertToPHPValue(null, $this->platform));
    }

    #[DataProviderExternal(Samples::class, 'stringInvalids')]
    public function testInvalidStoredValueThrowsWithoutEchoingIt(string $name, string $invalid): void
    {
        try {
            Type::getType($name)->convertToPHPValue($invalid, $this->platform);
            self::fail('An invalid stored value was accepted.');
        } catch (InvalidValueObjectException $exception) {
            self::assertInstanceOf(InvalidPostalCodeException::class, $exception);
            self::assertStringNotContainsString($invalid, $exception->getMessage());
        }
    }

    public function testThePostalCodeTypeReadsTheRegistryClassOfTheCountry(): void
    {
        $restored = Type::getType(PostalCodeType::NAME)->convertToPHPValue('GB:EC1A 1BB', $this->platform);

        self::assertInstanceOf(Postcode::class, $restored);
        self::assertSame('GB:EC1A 1BB', (string) $restored);
    }

    public function testTheNationalTypeRefusesAnotherCountryOnRead(): void
    {
        $this->expectException(InvalidPostalCodeException::class);

        Type::getType(GbPostcodeType::NAME)->convertToPHPValue('SE:987 65', $this->platform);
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

        $type->convertToDatabaseValue($foreign, $this->platform);
    }

    #[DataProviderExternal(Samples::class, 'stringNames')]
    public function testRefusesAPlainStringOnWrite(string $name): void
    {
        $this->expectException(InvalidArgumentException::class);

        Type::getType($name)->convertToDatabaseValue('GB:EC1A 1BB', $this->platform);
    }

    #[DataProviderExternal(Samples::class, 'stringNames')]
    public function testRefusesANonStringStoredValue(string $name): void
    {
        $this->expectException(InvalidArgumentException::class);

        Type::getType($name)->convertToPHPValue(123, $this->platform);
    }

    public function testThePostalCodeTypeAcceptsAnyCountrysClass(): void
    {
        $type = Type::getType(PostalCodeType::NAME);

        self::assertSame('SE:987 65', $type->convertToDatabaseValue(PostalCode::from('SE:987 65'), $this->platform));
    }
}

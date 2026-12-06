<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Postal\Doctrine\Tests\Unit\Orm;

use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\Type;
use InvalidArgumentException;
use MSSTC4PHP\ValueObject\Contract\ValueObject;
use MSSTC4PHP\ValueObject\Exception\InvalidValueObjectException;
use MSSTC4PHP\ValueObject\I18n\CountryCode;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Orm\PostalAddressType;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Orm\TypeRegistrar;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Tests\Support\Samples;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Tests\Support\Sqlite;
use MSSTC4PHP\ValueObject\Postal\Exception\InvalidPostalAddressException;
use MSSTC4PHP\ValueObject\Postal\PostalCode;
use Override;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProviderExternal;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(PostalAddressType::class)]
#[UsesClass(TypeRegistrar::class)]
final class CompositeTypesTest extends TestCase
{
    private AbstractPlatform $platform;

    #[Override]
    protected function setUp(): void
    {
        TypeRegistrar::registerAll();
        $this->platform = Sqlite::platform();
    }

    /**
     * @param array<string, string|null> $payload
     */
    #[DataProviderExternal(Samples::class, 'composites')]
    public function testStoresTheCodecPayloadAsJson(string $name, ValueObject $vo, array $payload): void
    {
        $stored = Type::getType($name)->convertToDatabaseValue($vo, $this->platform);

        self::assertIsString($stored);
        self::assertSame($payload, \json_decode($stored, true, 512, \JSON_THROW_ON_ERROR));
    }

    /**
     * @param array<string, string|null> $payload
     */
    #[DataProviderExternal(Samples::class, 'composites')]
    public function testRoundTrips(string $name, ValueObject $vo, array $payload): void
    {
        $type = Type::getType($name);

        $restored = $type->convertToPHPValue($type->convertToDatabaseValue($vo, $this->platform), $this->platform);

        self::assertInstanceOf($vo::class, $restored);
        self::assertTrue($vo->equals($restored));
        self::assertSame(\json_encode($vo), \json_encode($restored));
    }

    #[DataProviderExternal(Samples::class, 'compositeNames')]
    public function testColumnIsText(string $name): void
    {
        self::assertSame('CLOB', Type::getType($name)->getSQLDeclaration([], $this->platform));
    }

    #[DataProviderExternal(Samples::class, 'compositeNames')]
    public function testNullRoundTrips(string $name): void
    {
        $type = Type::getType($name);

        self::assertNull($type->convertToDatabaseValue(null, $this->platform));
        self::assertNull($type->convertToPHPValue(null, $this->platform));
    }

    #[DataProviderExternal(Samples::class, 'compositeNames')]
    public function testRefusesAnotherValueObjectOnWrite(string $name): void
    {
        $this->expectException(InvalidArgumentException::class);

        Type::getType($name)->convertToDatabaseValue(PostalCode::of('EC1A 1BB', CountryCode::GB), $this->platform);
    }

    #[DataProviderExternal(Samples::class, 'compositeNames')]
    public function testRefusesInvalidJson(string $name): void
    {
        $this->expectException(InvalidArgumentException::class);

        Type::getType($name)->convertToPHPValue('{', $this->platform);
    }

    #[DataProviderExternal(Samples::class, 'compositeNames')]
    public function testRefusesAStoredPayloadWithAnUnknownKeyWithoutEchoingIt(string $name): void
    {
        try {
            Type::getType($name)->convertToPHPValue('{"country":"GB","locality":"London","line1":"a","zzqq9":"x"}', $this->platform);
            self::fail('A payload with an unknown key was accepted.');
        } catch (InvalidArgumentException $exception) {
            self::assertStringNotContainsString('zzqq9', $exception->getMessage());
        }
    }

    #[DataProviderExternal(Samples::class, 'compositeNames')]
    public function testRefusesAnInvalidFieldWithoutEchoingIt(string $name): void
    {
        try {
            Type::getType($name)->convertToPHPValue('{"country":"GB","locality":"London","line1":"a","postalCode":"ZZQQ9"}', $this->platform);
            self::fail('An invalid postal code was accepted.');
        } catch (InvalidValueObjectException $exception) {
            self::assertStringNotContainsString('ZZQQ9', $exception->getMessage());
        }
    }

    #[DataProviderExternal(Samples::class, 'compositeNames')]
    public function testRefusesAMissingRequiredKey(string $name): void
    {
        $this->expectException(InvalidArgumentException::class);

        Type::getType($name)->convertToPHPValue('{"country":"GB","locality":"London"}', $this->platform);
    }

    #[DataProviderExternal(Samples::class, 'compositeNames')]
    public function testRefusesABlankLocalityAsAnAddressError(string $name): void
    {
        $this->expectException(InvalidPostalAddressException::class);

        Type::getType($name)->convertToPHPValue('{"country":"GB","locality":" ","line1":"a"}', $this->platform);
    }

    #[DataProviderExternal(Samples::class, 'compositeNames')]
    public function testRefusesANonStringColumnValue(string $name): void
    {
        $this->expectException(InvalidArgumentException::class);

        Type::getType($name)->convertToPHPValue(['country' => 'GB'], $this->platform);
    }
}

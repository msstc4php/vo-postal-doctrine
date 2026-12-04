<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Postal\Doctrine\Tests\Unit\Odm;

use Doctrine\ODM\MongoDB\Types\Type;
use InvalidArgumentException;
use MSSTC4PHP\ValueObject\Contract\ValueObject;
use MSSTC4PHP\ValueObject\Exception\InvalidValueObjectException;
use MSSTC4PHP\ValueObject\I18n\CountryCode;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Odm\PostalAddressType;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Odm\TypeRegistrar;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Tests\Support\Samples;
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
    #[Override]
    protected function setUp(): void
    {
        TypeRegistrar::registerAll();
    }

    /**
     * @param array<string, string|null> $payload
     */
    #[DataProviderExternal(Samples::class, 'composites')]
    public function testStoresTheCodecPayloadAsSubDocument(string $name, ValueObject $vo, array $payload): void
    {
        self::assertSame($payload, Type::getType($name)->convertToDatabaseValue($vo));
    }

    /**
     * @param array<string, string|null> $payload
     */
    #[DataProviderExternal(Samples::class, 'composites')]
    public function testRoundTrips(string $name, ValueObject $vo, array $payload): void
    {
        $type = Type::getType($name);

        $restored = $type->convertToPHPValue($type->convertToDatabaseValue($vo));

        self::assertInstanceOf($vo::class, $restored);
        self::assertTrue($vo->equals($restored));
        self::assertSame(\json_encode($vo), \json_encode($restored));
    }

    #[DataProviderExternal(Samples::class, 'compositeNames')]
    public function testNullRoundTrips(string $name): void
    {
        $type = Type::getType($name);

        self::assertNull($type->convertToDatabaseValue(null));
        self::assertNull($type->convertToPHPValue(null));
    }

    #[DataProviderExternal(Samples::class, 'compositeNames')]
    public function testRefusesAnotherValueObjectOnWrite(string $name): void
    {
        $this->expectException(InvalidArgumentException::class);

        Type::getType($name)->convertToDatabaseValue(PostalCode::of('EC1A 1BB', CountryCode::GB));
    }

    #[DataProviderExternal(Samples::class, 'compositeNames')]
    public function testRefusesAStoredPayloadWithAnUnknownKeyWithoutEchoingIt(string $name): void
    {
        try {
            Type::getType($name)->convertToPHPValue(['country' => 'GB', 'locality' => 'London', 'line1' => 'a', 'zzqq9' => 'x']);
            self::fail('A payload with an unknown key was accepted.');
        } catch (InvalidArgumentException $exception) {
            self::assertStringNotContainsString('zzqq9', $exception->getMessage());
        }
    }

    #[DataProviderExternal(Samples::class, 'compositeNames')]
    public function testRefusesAnInvalidFieldWithoutEchoingIt(string $name): void
    {
        try {
            Type::getType($name)->convertToPHPValue(['country' => 'GB', 'locality' => 'London', 'line1' => 'a', 'postalCode' => 'ZZQQ9']);
            self::fail('An invalid postal code was accepted.');
        } catch (InvalidValueObjectException $exception) {
            self::assertStringNotContainsString('ZZQQ9', $exception->getMessage());
        }
    }

    #[DataProviderExternal(Samples::class, 'compositeNames')]
    public function testRefusesAMissingRequiredKey(string $name): void
    {
        $this->expectException(InvalidArgumentException::class);

        Type::getType($name)->convertToPHPValue(['country' => 'GB', 'locality' => 'London']);
    }

    #[DataProviderExternal(Samples::class, 'compositeNames')]
    public function testRefusesABlankLocalityAsAnAddressError(string $name): void
    {
        $this->expectException(InvalidPostalAddressException::class);

        Type::getType($name)->convertToPHPValue(['country' => 'GB', 'locality' => ' ', 'line1' => 'a']);
    }

    #[DataProviderExternal(Samples::class, 'compositeNames')]
    public function testRefusesANonArrayStoredValue(string $name): void
    {
        $this->expectException(InvalidArgumentException::class);

        Type::getType($name)->convertToPHPValue('{"country":"GB"}');
    }
}

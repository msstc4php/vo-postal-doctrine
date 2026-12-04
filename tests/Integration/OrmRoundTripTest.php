<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Postal\Doctrine\Tests\Integration;

use Composer\InstalledVersions;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\DriverManager;
use Doctrine\ORM\Configuration;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\Mapping\Driver\AttributeDriver;
use Doctrine\ORM\Tools\SchemaTool;
use MSSTC4PHP\ValueObject\I18n\CountryCode;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Orm\PostalAddressType;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Orm\PostalCodeType;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Orm\TypeRegistrar;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Tests\Support\Orm\Customer;
use MSSTC4PHP\ValueObject\Postal\PostalAddress;
use MSSTC4PHP\ValueObject\Postal\PostalCode;
use MSSTC4PHP\ValueObject\Postal\Us\ZipCode;
use Override;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

/**
 * Contains public sector information licensed under the Open Government Licence v3.0
 * (the postcode `EC1A 1BB` is from the gov.uk ILR Specification Appendix C).
 */
#[CoversClass(PostalCodeType::class)]
#[CoversClass(PostalAddressType::class)]
#[CoversClass(TypeRegistrar::class)]
final class OrmRoundTripTest extends TestCase
{
    private Connection $connection;

    private EntityManager $entityManager;

    #[Override]
    protected function setUp(): void
    {
        TypeRegistrar::registerAll();

        $this->connection = DriverManager::getConnection(['driver' => 'pdo_sqlite', 'memory' => true]);
        $config = new Configuration();
        $config->setMetadataDriverImpl(new AttributeDriver([__DIR__ . '/../Support/Orm']));
        $config->setProxyDir(\sys_get_temp_dir() . '/postal-proxies');
        $config->setProxyNamespace('PostalProxies');
        // ORM 3.3 (the lowest supported) has no native lazy objects and falls back to its own proxies.
        if (\version_compare(InstalledVersions::getVersion('doctrine/orm') ?? '0', '3.4.0', '>=')) {
            $config->enableNativeLazyObjects(true);
        }

        $this->entityManager = new EntityManager($this->connection, $config);
        new SchemaTool($this->entityManager)->createSchema([$this->entityManager->getClassMetadata(Customer::class)]);
    }

    public function testSchemaDeclaresTheColumnLengthOfThePostalCode(): void
    {
        $sql = \implode("\n", new SchemaTool($this->entityManager)->getCreateSchemaSql(
            [$this->entityManager->getClassMetadata(Customer::class)],
        ));

        self::assertStringContainsString('postcode VARCHAR(15) DEFAULT NULL', $sql);
    }

    public function testAPostalCodeReloadsAsTheClassOfItsCountry(): void
    {
        $postcode = PostalCode::of('123456789', CountryCode::US);
        $this->entityManager->persist(new Customer($postcode));
        $this->entityManager->flush();
        $this->entityManager->clear();

        $customer = $this->entityManager->getRepository(Customer::class)->findOneBy([]);

        self::assertSame('US:12345-6789', $this->connection->fetchOne('SELECT postcode FROM customer'));
        self::assertInstanceOf(Customer::class, $customer);
        self::assertInstanceOf(ZipCode::class, $customer->postcode);
        self::assertTrue($postcode->equals($customer->postcode));
        self::assertNull($customer->address);
    }

    public function testAnAddressSurvivesAFlushAndReload(): void
    {
        $address = PostalAddress::of(CountryCode::GB, 'London', ['10 Example Street', 'Flat 2'], 'EC1A 1BB', 'Westminster', 'Greater London');
        $this->entityManager->persist(new Customer(address: $address));
        $this->entityManager->flush();
        $this->entityManager->clear();

        $customer = $this->entityManager->getRepository(Customer::class)->findOneBy([]);

        self::assertInstanceOf(Customer::class, $customer);
        self::assertNull($customer->postcode);
        self::assertInstanceOf(PostalAddress::class, $customer->address);
        self::assertTrue($address->equals($customer->address));
    }

    public function testAnAddressOfMultibyteFieldsAtTheBoundSurvivesAndIsStoredUnmasked(): void
    {
        $field = \str_repeat('ж', PostalAddress::MAX_FIELD_LENGTH);
        $private = \str_repeat('щ', PostalAddress::MAX_FIELD_LENGTH);
        $address = PostalAddress::of(CountryCode::GB, $field, [$private, $private, $private, $private], 'EC1A 1BB', $private, $field);
        $this->entityManager->persist(new Customer(address: $address));
        $this->entityManager->flush();
        $this->entityManager->clear();

        $customer = $this->entityManager->getRepository(Customer::class)->findOneBy([]);
        $stored = $this->connection->fetchOne('SELECT address FROM customer');

        self::assertInstanceOf(Customer::class, $customer);
        self::assertInstanceOf(PostalAddress::class, $customer->address);
        self::assertTrue($address->equals($customer->address));
        self::assertSame($field, $customer->address->locality);

        self::assertIsString($stored);
        $payload = \json_decode($stored, true, 512, \JSON_THROW_ON_ERROR);
        self::assertIsArray($payload);
        foreach (['locality', 'administrativeArea'] as $key) {
            self::assertSame($field, $payload[$key]);
        }
        foreach (['line1', 'line2', 'line3', 'line4', 'dependentLocality'] as $key) {
            self::assertSame($private, $payload[$key]);
        }
        self::assertSame('EC1A 1BB', $payload['postalCode']);

        self::assertStringNotContainsString('щ', $address->masked());
        self::assertSame($payload, \json_decode(\json_encode($address, \JSON_THROW_ON_ERROR), true, 512, \JSON_THROW_ON_ERROR));
    }
}

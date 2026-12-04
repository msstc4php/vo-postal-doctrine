<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Postal\Doctrine\Tests\Integration;

use Doctrine\ODM\MongoDB\Configuration;
use Doctrine\ODM\MongoDB\DocumentManager;
use Doctrine\ODM\MongoDB\Mapping\Driver\AttributeDriver;
use MongoDB\Client;
use MongoDB\Driver\Exception\Exception as MongoException;
use MSSTC4PHP\ValueObject\I18n\CountryCode;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Odm\PostalAddressType;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Odm\PostalCodeType;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Odm\TypeRegistrar;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Tests\Support\Odm\Customer;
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
final class OdmRoundTripTest extends TestCase
{
    private const string DATABASE = 'vo_postal_doctrine_test';

    private DocumentManager $documentManager;

    private Client $client;

    private bool $connected = false;

    #[Override]
    protected function setUp(): void
    {
        $uri = \getenv('MONGODB_URI');
        $server = $uri !== false && $uri !== '' ? $uri : 'mongodb://127.0.0.1:27017';
        $this->client = new Client($server, ['serverSelectionTimeoutMS' => 1000]);

        try {
            $this->client->selectDatabase('admin')->command(['ping' => 1]);
        } catch (MongoException) {
            self::markTestSkipped('MongoDB is not reachable; set MONGODB_URI to run the ODM integration test.');
        }

        $this->connected = true;
        TypeRegistrar::registerAll();
        $this->client->dropDatabase(self::DATABASE);

        $config = new Configuration();
        $config->setDefaultDB(self::DATABASE);
        $config->setMetadataDriverImpl(new AttributeDriver([__DIR__ . '/../Support/Odm']));
        $config->setProxyDir(\sys_get_temp_dir() . '/postal-proxies');
        $config->setProxyNamespace('PostalProxies');
        $config->setHydratorDir(\sys_get_temp_dir() . '/postal-hydrators');
        $config->setHydratorNamespace('PostalHydrators');
        $config->setAutoGenerateProxyClasses(Configuration::AUTOGENERATE_EVAL);
        $config->setAutoGenerateHydratorClasses(Configuration::AUTOGENERATE_EVAL);

        $this->documentManager = DocumentManager::create($this->client, $config);
    }

    #[Override]
    protected function tearDown(): void
    {
        if ($this->connected) {
            $this->client->dropDatabase(self::DATABASE);
        }
    }

    public function testAPostalCodeReloadsAsTheClassOfItsCountry(): void
    {
        $postcode = PostalCode::of('123456789', CountryCode::US);
        $this->documentManager->persist(new Customer($postcode));
        $this->documentManager->flush();
        $this->documentManager->clear();

        $customer = $this->documentManager->getRepository(Customer::class)->findOneBy([]);

        self::assertSame('US:12345-6789', $this->raw()['postcode']);
        self::assertInstanceOf(Customer::class, $customer);
        self::assertInstanceOf(ZipCode::class, $customer->postcode);
        self::assertTrue($postcode->equals($customer->postcode));
        self::assertNull($customer->address);
    }

    public function testAnAddressSurvivesAFlushAndReload(): void
    {
        $address = PostalAddress::of(CountryCode::GB, 'London', ['10 Example Street', 'Flat 2'], 'EC1A 1BB', 'Westminster', 'Greater London');
        $this->documentManager->persist(new Customer(address: $address));
        $this->documentManager->flush();
        $this->documentManager->clear();

        $customer = $this->documentManager->getRepository(Customer::class)->findOneBy([]);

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
        $this->documentManager->persist(new Customer(address: $address));
        $this->documentManager->flush();
        $this->documentManager->clear();

        $customer = $this->documentManager->getRepository(Customer::class)->findOneBy([]);
        $stored = $this->raw()['address'];

        self::assertInstanceOf(Customer::class, $customer);
        self::assertInstanceOf(PostalAddress::class, $customer->address);
        self::assertTrue($address->equals($customer->address));
        self::assertIsArray($stored);
        foreach (['locality', 'administrativeArea'] as $key) {
            self::assertSame($field, $stored[$key]);
        }
        foreach (['line1', 'line2', 'line3', 'line4', 'dependentLocality'] as $key) {
            self::assertSame($private, $stored[$key]);
        }
        self::assertSame('EC1A 1BB', $stored['postalCode']);
        self::assertStringNotContainsString('щ', $address->masked());
    }

    /**
     * @return array<array-key, mixed>
     */
    private function raw(): array
    {
        $raw = $this->client->selectCollection(self::DATABASE, 'customer')->findOne([], ['typeMap' => ['root' => 'array', 'document' => 'array']]);
        self::assertIsArray($raw);

        return $raw;
    }
}

<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Postal\Doctrine\Tests\Unit\Contract;

use Doctrine\DBAL\Types\Type as OrmType;
use Doctrine\ODM\MongoDB\Types\Type as OdmType;
use FilesystemIterator;
use MSSTC4PHP\ValueObject\Contract\StringConvertible;
use MSSTC4PHP\ValueObject\Contract\ValueObject;
use MSSTC4PHP\ValueObject\Payload\PayloadCodec;
use MSSTC4PHP\ValueObject\Postal\Codecs;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Odm\TypeRegistrar as OdmRegistrar;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Orm\TypeRegistrar as OrmRegistrar;
use MSSTC4PHP\ValueObject\Postal\Exception\InvalidPostalCodeException;
use MSSTC4PHP\ValueObject\Postal\Gb\Postcode;
use MSSTC4PHP\ValueObject\Postal\PostalAddress;
use MSSTC4PHP\ValueObject\Postal\PostalAddressCodec;
use MSSTC4PHP\ValueObject\Postal\PostalCode;
use MSSTC4PHP\ValueObject\Postal\SimplePostalCode;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use ReflectionClass;
use ReflectionMethod;
use SplFileInfo;

#[CoversNothing]
final class EveryPostalClassHasATypeTest extends TestCase
{
    private const string ROOT = 'MSSTC4PHP\\ValueObject\\Postal\\';

    /**
     * Type the property `PostalCode`: the registry class is chosen by the country on read, and SimplePostalCode is the
     * fallback class of the countries without a national rule.
     */
    private const array EXCLUDED = [SimplePostalCode::class];

    /**
     * @return iterable<string, array{'orm'|'odm'}>
     */
    public static function branches(): iterable
    {
        yield 'orm' => ['orm'];
        yield 'odm' => ['odm'];
    }

    /**
     * @param 'orm'|'odm' $branch
     */
    #[DataProvider('branches')]
    public function testEveryValueObjectHasExactlyOneType(string $branch): void
    {
        $mapped = [];
        foreach ($this->typeValueObjectClasses($branch) as $name => $class) {
            $mapped[$class][] = $name;
        }

        foreach ($this->valueObjectClasses() as $class) {
            self::assertCount(1, $mapped[$class] ?? [], \sprintf('%s needs exactly one %s type.', $class, $branch));
        }
    }

    /**
     * @param 'orm'|'odm' $branch
     */
    #[DataProvider('branches')]
    public function testNoTypeMapsAClassOutsideThePackage(string $branch): void
    {
        $expected = $this->valueObjectClasses();

        foreach ($this->typeValueObjectClasses($branch) as $name => $class) {
            self::assertContains($class, $expected, \sprintf('Type "%s" maps %s, which is not a postal value object.', $name, $class));
        }
    }

    public function testBothBranchesRegisterTheSameNamesInTheSameOrder(): void
    {
        self::assertSame(\array_keys(OrmRegistrar::types()), \array_keys(OdmRegistrar::types()));
    }

    public function testDiscoveryFindsTheAbstractClassTheNationalClassesAndTheAddress(): void
    {
        $classes = $this->valueObjectClasses();

        self::assertContains(PostalCode::class, $classes);
        self::assertContains(Postcode::class, $classes);
        self::assertContains(PostalAddress::class, $classes);
        self::assertCount(12, $classes);
        foreach ($classes as $class) {
            self::assertStringNotContainsString('\\Internal\\', $class);
            self::assertStringNotContainsString('Exception', $class);
        }
    }

    public function testTheCodecsTheExceptionAndTheFallbackClassGetNoType(): void
    {
        $mapped = \array_merge(\array_values($this->typeValueObjectClasses('orm')), \array_values($this->typeValueObjectClasses('odm')));

        foreach ([Codecs::class, PostalAddressCodec::class, InvalidPostalCodeException::class, ...self::EXCLUDED] as $excluded) {
            self::assertNotContains($excluded, $mapped);
            self::assertNotContains($excluded, $this->valueObjectClasses());
        }
    }

    /**
     * @return list<class-string> the abstract PostalCode, the non-abstract value objects outside Internal and the excluded
     */
    private function valueObjectClasses(): array
    {
        $classes = [PostalCode::class];
        foreach ($this->sourceClasses() as $reflection) {
            if (!$reflection->implementsInterface(ValueObject::class) || \in_array($reflection->getName(), self::EXCLUDED, true)) {
                continue;
            }

            self::assertTrue(
                $reflection->implementsInterface(StringConvertible::class) || $reflection->getName() === PostalAddress::class,
                \sprintf('%s is a value object without a string form or a codec; it needs a type.', $reflection->getName()),
            );
            $classes[] = $reflection->getName();
        }

        \sort($classes);

        return $classes;
    }

    /**
     * @return iterable<int, ReflectionClass<object>>
     */
    private function sourceClasses(): iterable
    {
        $anchorFile = new ReflectionClass(PostalAddress::class)->getFileName();
        self::assertIsString($anchorFile);
        $source = \dirname($anchorFile);
        $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($source, FilesystemIterator::SKIP_DOTS));

        foreach ($files as $file) {
            self::assertInstanceOf(SplFileInfo::class, $file);
            $path = $file->getPathname();
            if (!\str_ends_with($path, '.php')) {
                continue;
            }

            $class = self::ROOT . \str_replace('/', '\\', \substr($path, \strlen($source) + 1, -4));
            if (\str_starts_with($class, self::ROOT . 'Internal\\') || !\class_exists($class)) {
                continue;
            }

            $reflection = new ReflectionClass($class);
            if ($reflection->isAbstract() || $reflection->isEnum() || $reflection->isInterface()) {
                continue;
            }

            yield $reflection;
        }
    }

    /**
     * @param 'orm'|'odm' $branch
     *
     * @return array<string, class-string>
     */
    private function typeValueObjectClasses(string $branch): array
    {
        $classes = [];
        if ($branch === 'orm') {
            OrmRegistrar::registerAll();
            foreach (OrmRegistrar::types() as $name => $_) {
                $classes[$name] = $this->mappedClass(OrmType::getType($name));
            }

            return $classes;
        }

        OdmRegistrar::registerAll();
        foreach (OdmRegistrar::types() as $name => $_) {
            $classes[$name] = $this->mappedClass(OdmType::getType($name));
        }

        return $classes;
    }

    /**
     * @return class-string
     */
    private function mappedClass(object $type): string
    {
        if (\method_exists($type, 'valueObjectClass')) {
            $class = new ReflectionMethod($type, 'valueObjectClass')->invoke($type);
        } else {
            $codec = new ReflectionMethod($type, 'codec')->invoke($type);
            self::assertInstanceOf(PayloadCodec::class, $codec);
            $class = $codec->valueObjectClass();
        }

        self::assertIsString($class);
        self::assertTrue(\class_exists($class));

        return $class;
    }
}

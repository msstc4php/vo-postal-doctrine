<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Postal\Doctrine\Tests\Unit\Contract;

use Doctrine\DBAL\Types\Type;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Orm\TypeRegistrar;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Tests\Support\Samples;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Tests\Support\Sqlite;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProviderExternal;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;

/**
 * Every ORM string column follows the public `MAX_LENGTH` of the class its type maps: `VARCHAR(MAX_LENGTH)`.
 */
#[CoversNothing]
final class ColumnLengthsFollowTheLibraryBoundsTest extends TestCase
{
    /**
     * @param non-empty-string $name
     */
    #[DataProviderExternal(Samples::class, 'stringNames')]
    public function testTheColumnIsTheMaxLengthOfTheMappedClass(string $name): void
    {
        TypeRegistrar::registerAll();
        $type = Type::getType($name);
        $class = new ReflectionMethod($type, 'valueObjectClass')->invoke($type);
        self::assertIsString($class);
        $bound = \constant($class . '::MAX_LENGTH');
        self::assertIsInt($bound);

        self::assertSame(\sprintf('VARCHAR(%d)', $bound), $type->getSQLDeclaration([], Sqlite::platform()));
    }

    public function testEveryOrmStringTypeHasASample(): void
    {
        $sampled = [];
        foreach (Samples::strings() as [$name]) {
            $sampled[] = $name;
        }

        $strings = \array_values(\array_filter(\array_keys(TypeRegistrar::types()), static fn (string $name): bool => $name !== 'postal_address'));

        self::assertEqualsCanonicalizing($strings, $sampled);
    }
}

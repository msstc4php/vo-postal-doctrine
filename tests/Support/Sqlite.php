<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Postal\Doctrine\Tests\Support;

use Doctrine\DBAL\DriverManager;
use Doctrine\DBAL\Platforms\AbstractPlatform;

final class Sqlite
{
    // Rector 2.9.3 renames SQLitePlatform onto itself and drops its import, so tests must not name the class.
    public static function platform(): AbstractPlatform
    {
        return DriverManager::getConnection(['driver' => 'pdo_sqlite', 'memory' => true])->getDatabasePlatform();
    }
}

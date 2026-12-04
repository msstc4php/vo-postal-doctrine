<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Postal\Doctrine\Orm;

use MSSTC4PHP\ValueObject\Doctrine\Orm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\Postal\Us\ZipCode;
use Override;

final class UsZipCodeType extends AbstractStringVoType
{
    public const string NAME = 'postal_us_zip_code';

    #[Override]
    protected function valueObjectClass(): string
    {
        return ZipCode::class;
    }

    #[Override]
    protected function columnLength(): int
    {
        return ZipCode::MAX_LENGTH;
    }
}

<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Postal\Doctrine\Orm;

use MSSTC4PHP\ValueObject\Doctrine\Orm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\Postal\PostalCode;
use Override;

final class PostalCodeType extends AbstractStringVoType
{
    public const string NAME = 'postal_code';

    #[Override]
    protected function valueObjectClass(): string
    {
        return PostalCode::class;
    }

    #[Override]
    protected function columnLength(): int
    {
        return PostalCode::MAX_LENGTH;
    }
}

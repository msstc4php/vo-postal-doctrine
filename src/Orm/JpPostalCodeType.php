<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Postal\Doctrine\Orm;

use MSSTC4PHP\ValueObject\Doctrine\Orm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\Postal\Jp\PostalCode as JpPostalCode;
use Override;

final class JpPostalCodeType extends AbstractStringVoType
{
    public const string NAME = 'postal_jp_postal_code';

    #[Override]
    protected function valueObjectClass(): string
    {
        return JpPostalCode::class;
    }

    #[Override]
    protected function columnLength(): int
    {
        return JpPostalCode::MAX_LENGTH;
    }
}

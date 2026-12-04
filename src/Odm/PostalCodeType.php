<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Postal\Doctrine\Odm;

use MSSTC4PHP\ValueObject\Doctrine\Odm\AbstractStringVoType;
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
}

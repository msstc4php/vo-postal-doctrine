<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Postal\Doctrine\Odm;

use MSSTC4PHP\ValueObject\Doctrine\Odm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\Postal\Ca\PostalCode as CaPostalCode;
use Override;

final class CaPostalCodeType extends AbstractStringVoType
{
    public const string NAME = 'postal_ca_postal_code';

    #[Override]
    protected function valueObjectClass(): string
    {
        return CaPostalCode::class;
    }
}

<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Postal\Doctrine\Odm;

use MSSTC4PHP\ValueObject\Doctrine\Odm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\Postal\Kz\PostalCode as KzPostalCode;
use Override;

final class KzPostalCodeType extends AbstractStringVoType
{
    public const string NAME = 'postal_kz_postal_code';

    #[Override]
    protected function valueObjectClass(): string
    {
        return KzPostalCode::class;
    }
}

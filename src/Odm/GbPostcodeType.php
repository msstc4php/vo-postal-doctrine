<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Postal\Doctrine\Odm;

use MSSTC4PHP\ValueObject\Doctrine\Odm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\Postal\Gb\Postcode;
use Override;

final class GbPostcodeType extends AbstractStringVoType
{
    public const string NAME = 'postal_gb_postcode';

    #[Override]
    protected function valueObjectClass(): string
    {
        return Postcode::class;
    }
}

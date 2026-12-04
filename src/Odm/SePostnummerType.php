<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Postal\Doctrine\Odm;

use MSSTC4PHP\ValueObject\Doctrine\Odm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\Postal\Se\Postnummer;
use Override;

final class SePostnummerType extends AbstractStringVoType
{
    public const string NAME = 'postal_se_postnummer';

    #[Override]
    protected function valueObjectClass(): string
    {
        return Postnummer::class;
    }
}

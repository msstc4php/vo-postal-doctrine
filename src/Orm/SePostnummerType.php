<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Postal\Doctrine\Orm;

use MSSTC4PHP\ValueObject\Doctrine\Orm\AbstractStringVoType;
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

    #[Override]
    protected function columnLength(): int
    {
        return Postnummer::MAX_LENGTH;
    }
}

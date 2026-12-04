<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Postal\Doctrine\Orm;

use MSSTC4PHP\ValueObject\Doctrine\Orm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\Postal\Pl\KodPocztowy;
use Override;

final class PlKodPocztowyType extends AbstractStringVoType
{
    public const string NAME = 'postal_pl_kod_pocztowy';

    #[Override]
    protected function valueObjectClass(): string
    {
        return KodPocztowy::class;
    }

    #[Override]
    protected function columnLength(): int
    {
        return KodPocztowy::MAX_LENGTH;
    }
}

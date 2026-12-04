<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Postal\Doctrine\Orm;

use MSSTC4PHP\ValueObject\Doctrine\Orm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\Postal\Br\Cep;
use Override;

final class BrCepType extends AbstractStringVoType
{
    public const string NAME = 'postal_br_cep';

    #[Override]
    protected function valueObjectClass(): string
    {
        return Cep::class;
    }

    #[Override]
    protected function columnLength(): int
    {
        return Cep::MAX_LENGTH;
    }
}

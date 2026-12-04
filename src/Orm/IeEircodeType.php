<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Postal\Doctrine\Orm;

use MSSTC4PHP\ValueObject\Doctrine\Orm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\Postal\Ie\Eircode;
use Override;

final class IeEircodeType extends AbstractStringVoType
{
    public const string NAME = 'postal_ie_eircode';

    #[Override]
    protected function valueObjectClass(): string
    {
        return Eircode::class;
    }

    #[Override]
    protected function columnLength(): int
    {
        return Eircode::MAX_LENGTH;
    }
}

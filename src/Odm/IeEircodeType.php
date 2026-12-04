<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Postal\Doctrine\Odm;

use MSSTC4PHP\ValueObject\Doctrine\Odm\AbstractStringVoType;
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
}

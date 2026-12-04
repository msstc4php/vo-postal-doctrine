<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Postal\Doctrine\Odm;

use MSSTC4PHP\ValueObject\Doctrine\Odm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\Postal\Nl\Postcode as NlPostcode;
use Override;

final class NlPostcodeType extends AbstractStringVoType
{
    public const string NAME = 'postal_nl_postcode';

    #[Override]
    protected function valueObjectClass(): string
    {
        return NlPostcode::class;
    }
}

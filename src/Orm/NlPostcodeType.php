<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Postal\Doctrine\Orm;

use MSSTC4PHP\ValueObject\Doctrine\Orm\AbstractStringVoType;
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

    #[Override]
    protected function columnLength(): int
    {
        return NlPostcode::MAX_LENGTH;
    }
}

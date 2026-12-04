<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Postal\Doctrine\Odm;

use MSSTC4PHP\ValueObject\Doctrine\Odm\AbstractArrayVoType;
use MSSTC4PHP\ValueObject\Payload\PayloadCodec;
use MSSTC4PHP\ValueObject\Postal\PostalAddress;
use MSSTC4PHP\ValueObject\Postal\PostalAddressCodec;
use Override;

/**
 * @extends AbstractArrayVoType<PostalAddress>
 */
final class PostalAddressType extends AbstractArrayVoType
{
    public const string NAME = 'postal_address';

    /**
     * @return PayloadCodec<PostalAddress>
     */
    #[Override]
    protected function codec(): PayloadCodec
    {
        return new PostalAddressCodec();
    }
}

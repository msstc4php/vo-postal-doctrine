<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Postal\Doctrine\Orm;

use MSSTC4PHP\ValueObject\Doctrine\Orm\AbstractJsonVoType;
use MSSTC4PHP\ValueObject\Payload\PayloadCodec;
use MSSTC4PHP\ValueObject\Postal\PostalAddress;
use MSSTC4PHP\ValueObject\Postal\PostalAddressCodec;
use Override;

/**
 * @extends AbstractJsonVoType<PostalAddress>
 */
final class PostalAddressType extends AbstractJsonVoType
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

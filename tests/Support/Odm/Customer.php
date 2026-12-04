<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Postal\Doctrine\Tests\Support\Odm;

use Doctrine\ODM\MongoDB\Mapping\Annotations as ODM;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Odm\PostalAddressType;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Odm\PostalCodeType;
use MSSTC4PHP\ValueObject\Postal\PostalAddress;
use MSSTC4PHP\ValueObject\Postal\PostalCode;

#[ODM\Document(collection: 'customer')]
class Customer
{
    #[ODM\Id]
    public ?string $id = null;

    public function __construct(
        #[ODM\Field(type: PostalCodeType::NAME, nullable: true)]
        public ?PostalCode $postcode = null,
        #[ODM\Field(type: PostalAddressType::NAME, nullable: true)]
        public ?PostalAddress $address = null,
    ) {
    }
}

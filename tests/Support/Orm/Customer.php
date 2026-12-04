<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Postal\Doctrine\Tests\Support\Orm;

use Doctrine\ORM\Mapping as ORM;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Orm\PostalAddressType;
use MSSTC4PHP\ValueObject\Postal\Doctrine\Orm\PostalCodeType;
use MSSTC4PHP\ValueObject\Postal\PostalAddress;
use MSSTC4PHP\ValueObject\Postal\PostalCode;

#[ORM\Entity]
#[ORM\Table(name: 'customer')]
class Customer
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id = null;

    public function __construct(
        #[ORM\Column(type: PostalCodeType::NAME, nullable: true)]
        public ?PostalCode $postcode = null,
        #[ORM\Column(type: PostalAddressType::NAME, nullable: true)]
        public ?PostalAddress $address = null,
    ) {
    }
}

<?php

namespace Cryonighter\ValidRequestBundle\Tests\Fixtures\DTO\UnionType;

use Cryonighter\ValidRequestBundle\Attribute\ValidRequest;
use Cryonighter\ValidRequestBundle\Tests\Fixtures\DTO\TypeGroups\CardPayment;
use Cryonighter\ValidRequestBundle\Tests\Fixtures\DTO\TypeGroups\CryptoPayment;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Объединение двух классов + Assert\Type с одним из них: класс определён однозначно.
 */
#[ValidRequest]
class ClassUnionWithTypeRequest
{
    public function __construct(
        #[Assert\Type(type: CardPayment::class)]
        #[Assert\Valid]
        public CardPayment|CryptoPayment $method,
    ) {}
}

<?php

namespace Cryonighter\ValidRequestBundle\Tests\Fixtures\DTO\UnionType;

use Cryonighter\ValidRequestBundle\Attribute\ValidRequest;
use Cryonighter\ValidRequestBundle\Tests\Fixtures\DTO\TypeGroups\CardPayment;
use Cryonighter\ValidRequestBundle\Tests\Fixtures\DTO\TypeGroups\CryptoPayment;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Объединение двух классов + по Assert\Type на каждый класс с разными группами:
 * класс выбирается по активной группе.
 */
#[ValidRequest]
class ClassUnionWithGroupsRequest
{
    public function __construct(
        #[Assert\Type(type: CardPayment::class, groups: ['Card'])]
        #[Assert\Type(type: CryptoPayment::class, groups: ['Crypto'])]
        #[Assert\Valid]
        public CardPayment|CryptoPayment $method,
    ) {}
}

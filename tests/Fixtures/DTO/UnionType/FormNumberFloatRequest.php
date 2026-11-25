<?php

namespace Cryonighter\ValidRequestBundle\Tests\Fixtures\DTO\UnionType;

use Cryonighter\ValidRequestBundle\Attribute\ValidRequest;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Передача формы. Assert\Type('float') перекрывает объединение int|float:
 * оба значения приводятся к float.
 */
#[ValidRequest]
class FormNumberFloatRequest
{
    public function __construct(
        #[Assert\Type('float')]
        public int|float $quantity,

        #[Assert\Type('float')]
        public int|float $price,
    ) {}
}

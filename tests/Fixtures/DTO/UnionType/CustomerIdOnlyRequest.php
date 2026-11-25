<?php

namespace Cryonighter\ValidRequestBundle\Tests\Fixtures\DTO\UnionType;

use Cryonighter\ValidRequestBundle\Attribute\ValidRequest;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Объединение int|Customer, но Assert\Type('int') выбирает примитив:
 * объект не собирается, данные в виде объекта — ошибка валидации.
 */
#[ValidRequest]
class CustomerIdOnlyRequest
{
    public function __construct(
        #[Assert\Type('int')]
        #[Assert\Valid]
        public int|Customer $customer,
    ) {}
}

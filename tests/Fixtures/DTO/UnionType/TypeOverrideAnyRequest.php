<?php

namespace Cryonighter\ValidRequestBundle\Tests\Fixtures\DTO\UnionType;

use Cryonighter\ValidRequestBundle\Attribute\ValidRequest;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Assert\Type со всеми типами объединения: допустимо любое скалярное значение, исходный тип значения сохраняется.
 */
#[ValidRequest]
class TypeOverrideAnyRequest
{
    public function __construct(
        #[Assert\Type(['int', 'float', 'string'])]
        public int|float|string $value,
    ) {}
}

<?php

namespace Cryonighter\ValidRequestBundle\Tests\Fixtures\DTO\UnionType;

use Cryonighter\ValidRequestBundle\Attribute\ValidRequest;

/**
 * Передача формы (все значения — строки).
 * Типы int|float без string: «1 024» превращается в int, «2.048,12» — во float.
 */
#[ValidRequest]
class FormNumberRequest
{
    public function __construct(
        public int|float $quantity,
        public int|float $price,
    ) {}
}

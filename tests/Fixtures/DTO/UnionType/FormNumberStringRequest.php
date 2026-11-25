<?php

namespace Cryonighter\ValidRequestBundle\Tests\Fixtures\DTO\UnionType;

use Cryonighter\ValidRequestBundle\Attribute\ValidRequest;

/**
 * Передача формы. string входит в объединение, а значения из формы всегда
 * строки — они уже подходят по типу, поэтому преобразования не происходит.
 */
#[ValidRequest]
class FormNumberStringRequest
{
    public function __construct(
        public int|float|string $quantity,
        public int|float|string $price,
    ) {}
}

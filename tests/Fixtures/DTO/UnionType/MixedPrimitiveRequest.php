<?php

namespace Cryonighter\ValidRequestBundle\Tests\Fixtures\DTO\UnionType;

use Cryonighter\ValidRequestBundle\Attribute\ValidRequest;

/**
 * Объединённый тип примитивов без дополнительных атрибутов.
 */
#[ValidRequest]
class MixedPrimitiveRequest
{
    public function __construct(
        public int|float|string|null $discount,
    ) {}
}

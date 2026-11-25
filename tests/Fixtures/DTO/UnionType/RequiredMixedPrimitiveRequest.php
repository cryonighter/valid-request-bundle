<?php

namespace Cryonighter\ValidRequestBundle\Tests\Fixtures\DTO\UnionType;

use Cryonighter\ValidRequestBundle\Attribute\ValidRequest;

/**
 * Объединённый тип примитивов без null.
 */
#[ValidRequest]
class RequiredMixedPrimitiveRequest
{
    public function __construct(
        public int|string $reference,
    ) {}
}

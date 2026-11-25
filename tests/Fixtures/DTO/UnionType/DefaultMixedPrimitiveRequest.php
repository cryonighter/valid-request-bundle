<?php

namespace Cryonighter\ValidRequestBundle\Tests\Fixtures\DTO\UnionType;

use Cryonighter\ValidRequestBundle\Attribute\ValidRequest;

/**
 * Объединённый тип со значением по умолчанию: при отсутствии поля
 * в запросе используется значение по умолчанию с исходным типом (int).
 */
#[ValidRequest]
class DefaultMixedPrimitiveRequest
{
    public function __construct(
        public int|string $limit = 25,
    ) {}
}

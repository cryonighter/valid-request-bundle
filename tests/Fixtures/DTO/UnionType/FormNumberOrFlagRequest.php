<?php

namespace Cryonighter\ValidRequestBundle\Tests\Fixtures\DTO\UnionType;

use Cryonighter\ValidRequestBundle\Attribute\ValidRequest;

/**
 * Передача формы, объединение int|bool.
 * Порядок попыток приведения не зависит от порядка в объявлении: int, float, bool.
 * «5» → int, «1» → int (а не bool), «yes» → true, «abc» → ошибка валидации.
 */
#[ValidRequest]
class FormNumberOrFlagRequest
{
    public function __construct(
        public bool|int $value,
    ) {}
}

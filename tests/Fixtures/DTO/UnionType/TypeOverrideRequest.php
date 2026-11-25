<?php

namespace Cryonighter\ValidRequestBundle\Tests\Fixtures\DTO\UnionType;

use Cryonighter\ValidRequestBundle\Attribute\ValidRequest;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Одно и то же значение отправляется во все поля. Тип свойства у всех полей
 * одинаковый (int|float|string), а допустимые значения определяет Assert\Type.
 */
#[ValidRequest]
class TypeOverrideRequest
{
    public function __construct(
        // Все три типа — любое скалярное значение допустимо
        #[Assert\Type(['int', 'float', 'string'])]
        public int|float|string $anyType,

        // int или строка из одних цифр
        #[Assert\Type(['int', 'digit'])]
        public int|float|string $intOrDigit,

        // Любое число, в том числе строкой
        #[Assert\Type('numeric')]
        public int|float|string $numeric,

        // bool или строка: числа недопустимы
        #[Assert\Type(['bool', 'string'])]
        public int|float|string $boolOrString,

        // Тип, которого нет в объединении свойства: допустимых значений нет
        #[Assert\Type('array')]
        public int|float|string $notScalar,
    ) {}
}

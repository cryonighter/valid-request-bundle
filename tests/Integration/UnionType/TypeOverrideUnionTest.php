<?php

namespace Cryonighter\ValidRequestBundle\Tests\Integration\UnionType;

use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Переопределение допустимых типов объединения через Assert\Type.
 */
class TypeOverrideUnionTest extends AbstractUnionTypeTestCase
{
    /**
     * Одно и то же значение отправляется в пять полей с разными Assert\Type.
     * Ошибки валидации должны быть ровно на тех полях, которые это значение не допускают.
     *
     * Поля: anyType ['int', 'float', 'string'], intOrDigit ['int', 'digit'],
     * numeric 'numeric', boolOrString ['bool', 'string'], notScalar 'array'.
     *
     * @param string[] $invalidFields
     */
    #[DataProvider('matrixProvider')]
    public function testOnlyExpectedFieldsReceiveViolations(mixed $value, array $invalidFields): void
    {
        $browser = $this->postJson('/union-type/override/matrix', [
            'anyType' => $value,
            'intOrDigit' => $value,
            'numeric' => $value,
            'boolOrString' => $value,
            'notScalar' => $value,
        ]);

        $this->assertResponseStatusCodeSame(422);
        $this->assertEqualsCanonicalizing($invalidFields, array_unique($this->getViolationPaths($browser)));
    }

    public static function matrixProvider(): iterable
    {
        yield 'int без дробной части' => [15, ['boolOrString', 'notScalar']];
        yield 'float с дробной частью' => [12.5, ['intOrDigit', 'boolOrString', 'notScalar']];
        yield 'string с целым числом' => ['15', ['notScalar']];
        yield 'string с дробным числом' => ['12.5', ['intOrDigit', 'notScalar']];
        yield 'string с буквами' => ['one', ['intOrDigit', 'numeric', 'notScalar']];
    }

    /**
     * Assert\Type(['int', 'float', 'string']): все пять вариантов валидны,
     * а значение сохраняет исходный тип.
     */
    #[DataProvider('anyTypeProvider')]
    public function testAllTypesOverrideAcceptsEveryValue(mixed $value, string $expectedType): void
    {
        $browser = $this->postJson('/union-type/override/any', ['value' => $value]);

        $this->assertResponseIsSuccessful();

        $data = $this->getJsonResponse($browser);

        $this->assertSame($value, $data['value']);
        $this->assertSame($expectedType, $data['type']);
    }

    public static function anyTypeProvider(): iterable
    {
        yield 'int без дробной части' => [15, 'int'];
        yield 'float с дробной частью' => [12.5, 'float'];
        yield 'string с целым числом' => ['15', 'string'];
        yield 'string с дробным числом' => ['12.5', 'string'];
        yield 'string с буквами' => ['one', 'string'];
    }

    /**
     * Assert\Type с типами не из объединения не расширяет допустимые значения:
     * массив не проходит даже при Assert\Type, перечисляющем все скалярные типы.
     */
    public function testArrayIsRejectedWhenAllScalarTypesAreAllowed(): void
    {
        $browser = $this->postJson('/union-type/override/any', ['value' => [1]]);

        $this->assertResponseStatusCodeSame(422);
        $this->assertContains('value', $this->getViolationPaths($browser));
    }
}

<?php

namespace Cryonighter\ValidRequestBundle\Tests\Integration\UnionType;

/**
 * Объединённые типы при передаче формы: все значения приходят строками,
 * поэтому бандл приводит их к первому подходящему типу объединения.
 * Порядок попыток: int, float, bool. string не преобразуется.
 */
class FormUnionTest extends AbstractUnionTypeTestCase
{
    // =========================================================================
    // int|float без string
    // =========================================================================

    /**
     * «1 024» → int, «2.048,12» → float.
     */
    public function testNumbersAreCastToNarrowestMatchingType(): void
    {
        $browser = $this->postForm('/union-type/form/number', [
            'quantity' => '1 024',
            'price' => '2.048,12',
        ]);

        $this->assertResponseIsSuccessful();

        $data = $this->getJsonResponse($browser);

        $this->assertSame(1024, $data['quantity']);
        $this->assertSame('int', $data['quantityType']);
        $this->assertSame(2048.12, $data['price']);
        $this->assertSame('float', $data['priceType']);
    }

    /**
     * Строка, не являющаяся числом, не приводится ни к int, ни к float — ошибка валидации.
     */
    public function testNonNumericStringReceivesViolation(): void
    {
        $browser = $this->postForm('/union-type/form/number', [
            'quantity' => 'one',
            'price' => '2.048,12',
        ]);

        $this->assertResponseStatusCodeSame(422);

        $paths = $this->getViolationPaths($browser);

        $this->assertContains('quantity', $paths);
        $this->assertNotContains('price', $paths);
    }

    // =========================================================================
    // Assert\Type('float') перекрывает объединение
    // =========================================================================

    /**
     * Assert\Type('float'): оба значения приводятся к float.
     */
    public function testFloatOverrideCastsBothToFloat(): void
    {
        $browser = $this->postForm('/union-type/form/number-float', [
            'quantity' => '1 024',
            'price' => '2.048,12',
        ]);

        $this->assertResponseIsSuccessful();

        $data = $this->getJsonResponse($browser);

        $this->assertSame(1024.0, $data['quantity']);
        $this->assertSame('float', $data['quantityType']);
        $this->assertSame(2048.12, $data['price']);
        $this->assertSame('float', $data['priceType']);
    }

    // =========================================================================
    // int|float|string: string уже подходит, преобразования нет
    // =========================================================================

    /**
     * Если string входит в объединение — значения остаются строками как есть.
     */
    public function testStringInUnionDisablesCasting(): void
    {
        $browser = $this->postForm('/union-type/form/number-string', [
            'quantity' => '1 024',
            'price' => '2.048,12',
        ]);

        $this->assertResponseIsSuccessful();

        $data = $this->getJsonResponse($browser);

        $this->assertSame('1 024', $data['quantity']);
        $this->assertSame('string', $data['quantityType']);
        $this->assertSame('2.048,12', $data['price']);
        $this->assertSame('string', $data['priceType']);
    }

    // =========================================================================
    // bool|int: порядок попыток не зависит от порядка в объявлении
    // =========================================================================

    /**
     * «5» → int.
     */
    public function testNumberFromFormIsCastToIntInBoolIntUnion(): void
    {
        $data = $this->requestFlag('5');

        $this->assertSame(5, $data['value']);
        $this->assertSame('int', $data['type']);
    }

    /**
     * «1» подходит и к int, и к bool: int пробуется раньше, значит результат — int 1.
     */
    public function testAmbiguousOneIsCastToInt(): void
    {
        $data = $this->requestFlag('1');

        $this->assertSame(1, $data['value']);
        $this->assertSame('int', $data['type']);
    }

    /**
     * «yes» не число, но допустимое строковое представление bool → true.
     */
    public function testBoolWordIsCastToBool(): void
    {
        $data = $this->requestFlag('yes');

        $this->assertTrue($data['value']);
        $this->assertSame('bool', $data['type']);
    }

    /**
     * Строка, не подходящая ни под один тип, — ошибка валидации.
     */
    public function testUnparseableValueReceivesViolation(): void
    {
        $browser = $this->postForm('/union-type/form/number-or-flag', ['value' => 'abc']);

        $this->assertResponseStatusCodeSame(422);
        $this->assertContains('value', $this->getViolationPaths($browser));
    }

    private function requestFlag(string $value): array
    {
        $browser = $this->postForm('/union-type/form/number-or-flag', ['value' => $value]);

        $this->assertResponseIsSuccessful();

        return $this->getJsonResponse($browser);
    }
}

<?php

namespace Cryonighter\ValidRequestBundle\Tests\Integration\UnionType;

use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Объединённые типы примитивов без Assert\Type, данные передаются в JSON.
 */
class PrimitiveUnionTest extends AbstractUnionTypeTestCase
{
    // =========================================================================
    // int|float|string|null: значение сохраняет исходный тип
    // =========================================================================

    public static function validValuesProvider(): iterable
    {
        yield 'int без дробной части' => [15, 'int'];
        yield 'float с дробной частью' => [12.5, 'float'];
        yield 'string с целым числом' => ['15', 'string'];
        yield 'string с дробным числом' => ['12.5', 'string'];
        yield 'string с буквами' => ['one', 'string'];
        yield 'null' => [null, 'null'];
    }

    /**
     * Значение допустимого типа проходит валидацию и сохраняет тип, с которым пришло.
     */
    #[DataProvider('validValuesProvider')]
    public function testValueKeepsOriginalType(mixed $value, string $expectedType): void
    {
        $browser = $this->postJson('/union-type/primitive/mixed', ['discount' => $value]);

        $this->assertResponseIsSuccessful();

        $data = $this->getJsonResponse($browser);

        $this->assertSame($value, $data['value']);
        $this->assertSame($expectedType, $data['type']);
    }

    /**
     * Массив не входит в объединение — ошибка валидации.
     */
    public function testArrayReceivesViolation(): void
    {
        $browser = $this->postJson('/union-type/primitive/mixed', ['discount' => [1, 2]]);

        $this->assertResponseStatusCodeSame(422);
        $this->assertContains('discount', $this->getViolationPaths($browser));
    }

    /**
     * Ассоциативный массив (JSON-объект) тоже не входит в объединение примитивов.
     */
    public function testJsonObjectReceivesViolation(): void
    {
        $browser = $this->postJson('/union-type/primitive/mixed', ['discount' => ['amount' => 10]]);

        $this->assertResponseStatusCodeSame(422);
        $this->assertContains('discount', $this->getViolationPaths($browser));
    }

    /**
     * Булево значение не входит в int|float|string|null — ошибка валидации,
     * молчаливого приведения true → 1 быть не должно.
     */
    public function testBoolReceivesViolation(): void
    {
        $browser = $this->postJson('/union-type/primitive/mixed', ['discount' => true]);

        $this->assertResponseStatusCodeSame(422);
        $this->assertContains('discount', $this->getViolationPaths($browser));
    }

    // =========================================================================
    // Обязательность и значения по умолчанию
    // =========================================================================

    /**
     * Объединение без null: отсутствие поля — ошибка валидации.
     */
    public function testMissingFieldOfNonNullableUnionReceivesViolation(): void
    {
        $browser = $this->postJson('/union-type/primitive/required', ['other' => 1]);

        $this->assertResponseStatusCodeSame(422);
        $this->assertContains('reference', $this->getViolationPaths($browser));
    }

    /**
     * Объединение без null: явный null — ошибка валидации.
     */
    public function testNullForNonNullableUnionReceivesViolation(): void
    {
        $browser = $this->postJson('/union-type/primitive/required', ['reference' => null]);

        $this->assertResponseStatusCodeSame(422);
        $this->assertContains('reference', $this->getViolationPaths($browser));
    }

    /**
     * Значение по умолчанию используется при отсутствии поля и сохраняет свой тип.
     */
    public function testDefaultValueIsUsedWhenFieldIsMissing(): void
    {
        $browser = $this->postJson('/union-type/primitive/default', ['other' => 1]);

        $this->assertResponseIsSuccessful();

        $data = $this->getJsonResponse($browser);

        $this->assertSame(25, $data['value']);
        $this->assertSame('int', $data['type']);
    }

    /**
     * Переданное значение заменяет значение по умолчанию.
     */
    public function testPassedValueOverridesDefault(): void
    {
        $browser = $this->postJson('/union-type/primitive/default', ['limit' => 'all']);

        $this->assertResponseIsSuccessful();

        $data = $this->getJsonResponse($browser);

        $this->assertSame('all', $data['value']);
        $this->assertSame('string', $data['type']);
    }
}

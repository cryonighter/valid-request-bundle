<?php

namespace Cryonighter\ValidRequestBundle\Tests\Integration\UnionType;

use Cryonighter\ValidRequestBundle\Tests\Fixtures\DTO\UnionType\Customer;

/**
 * Объединение примитива и объекта: клиент — это либо id существующего клиента (int),
 * либо данные нового клиента (объект Customer).
 */
class ObjectUnionTest extends AbstractUnionTypeTestCase
{
    // =========================================================================
    // int|Customer
    // =========================================================================

    /**
     * В запросе int — в результате int.
     */
    public function testIntStaysInt(): void
    {
        $browser = $this->postJson('/union-type/object/ref', ['customer' => 42]);

        $this->assertResponseIsSuccessful();

        $data = $this->getJsonResponse($browser);

        $this->assertSame('int', $data['type']);
        $this->assertSame(42, $data['customer']);
    }

    /**
     * В запросе объект — в результате объект Customer.
     */
    public function testObjectBecomesCustomer(): void
    {
        $browser = $this->postJson('/union-type/object/ref', [
            'customer' => ['name' => 'John Smith', 'email' => 'john@example.com'],
        ]);

        $this->assertResponseIsSuccessful();

        $data = $this->getJsonResponse($browser);

        $this->assertSame(Customer::class, $data['type']);
        $this->assertSame(['name' => 'John Smith', 'email' => 'john@example.com'], $data['customer']);
    }

    /**
     * Объект с отсутствующим обязательным полем (email) и лишним полем (phone):
     * ошибки на обоих полях, а не одна общая ошибка на customer.
     */
    public function testObjectWithMissingAndExtraFieldsReceivesViolations(): void
    {
        $browser = $this->postJson('/union-type/object/ref', [
            'customer' => ['name' => 'John Smith', 'phone' => '+10000000000'],
        ]);

        $this->assertResponseStatusCodeSame(422);

        $paths = $this->getViolationPaths($browser);

        $this->assertContains('customer.email', $paths);
        $this->assertContains('customer.phone', $paths);
        $this->assertNotContains('customer.name', $paths);
        $this->assertNotContains('customer', $paths);
    }

    /**
     * Ограничения вложенного объекта работают: некорректный email — ошибка на customer.email.
     */
    public function testObjectFieldConstraintsAreApplied(): void
    {
        $browser = $this->postJson('/union-type/object/ref', [
            'customer' => ['name' => 'John Smith', 'email' => 'not-an-email'],
        ]);

        $this->assertResponseStatusCodeSame(422);
        $this->assertContains('customer.email', $this->getViolationPaths($browser));
    }

    /**
     * В JSON строка не является ни int, ни объектом — ошибка валидации.
     */
    public function testJsonStringReceivesViolation(): void
    {
        $browser = $this->postJson('/union-type/object/ref', ['customer' => 'John Smith']);

        $this->assertResponseStatusCodeSame(422);
        $this->assertContains('customer', $this->getViolationPaths($browser));
    }

    /**
     * Дробное число не подходит ни под int, ни под объект — ошибка валидации.
     */
    public function testFloatReceivesViolation(): void
    {
        $browser = $this->postJson('/union-type/object/ref', ['customer' => 4.2]);

        $this->assertResponseStatusCodeSame(422);
        $this->assertContains('customer', $this->getViolationPaths($browser));
    }

    /**
     * null при объединении без null — ошибка валидации.
     */
    public function testNullReceivesViolation(): void
    {
        $browser = $this->postJson('/union-type/object/ref', ['customer' => null]);

        $this->assertResponseStatusCodeSame(422);
        $this->assertContains('customer', $this->getViolationPaths($browser));
    }

    /**
     * Пустой массив — это объект без полей, а не «ничего»: ошибки на обязательных полях объекта.
     */
    public function testEmptyObjectReceivesViolationsForRequiredFields(): void
    {
        $browser = $this->postJson('/union-type/object/ref', ['customer' => (object) []]);

        $this->assertResponseStatusCodeSame(422);

        $paths = $this->getViolationPaths($browser);

        $this->assertContains('customer.name', $paths);
        $this->assertContains('customer.email', $paths);
    }

    // =========================================================================
    // Передача формы
    // =========================================================================

    /**
     * В форме «42» — строка, но в объединении есть int, поэтому значение приводится к int.
     */
    public function testFormStringWithIntegerIsCastToInt(): void
    {
        $browser = $this->postForm('/union-type/object/ref', ['customer' => '42']);

        $this->assertResponseIsSuccessful();

        $data = $this->getJsonResponse($browser);

        $this->assertSame('int', $data['type']);
        $this->assertSame(42, $data['customer']);
    }

    /**
     * Вложенный массив формы собирается в объект Customer.
     */
    public function testFormNestedArrayBecomesCustomer(): void
    {
        $browser = $this->postForm('/union-type/object/ref', [
            'customer' => ['name' => 'John Smith', 'email' => 'john@example.com'],
        ]);

        $this->assertResponseIsSuccessful();

        $data = $this->getJsonResponse($browser);

        $this->assertSame(['name' => 'John Smith', 'email' => 'john@example.com'], $data['customer']);
    }

    // =========================================================================
    // int|Customer|null
    // =========================================================================

    /**
     * Nullable-объединение: null допустим.
     */
    public function testNullableUnionAcceptsNull(): void
    {
        $browser = $this->postJson('/union-type/object/nullable-ref', ['customer' => null]);

        $this->assertResponseIsSuccessful();

        $data = $this->getJsonResponse($browser);

        $this->assertSame('null', $data['type']);
        $this->assertNull($data['customer']);
    }

    /**
     * Nullable-объединение по-прежнему принимает int и объект.
     */
    public function testNullableUnionStillAcceptsIntAndObject(): void
    {
        $browser = $this->postJson('/union-type/object/nullable-ref', ['customer' => 7]);

        $this->assertResponseIsSuccessful();
        $this->assertSame('int', $this->getJsonResponse($browser)['type']);

        $browser = $this->postJson('/union-type/object/nullable-ref', [
            'customer' => ['name' => 'John Smith', 'email' => 'john@example.com'],
        ]);

        $this->assertResponseIsSuccessful();
        $this->assertSame(Customer::class, $this->getJsonResponse($browser)['type']);
    }

    // =========================================================================
    // Assert\Type('int') выбирает примитив
    // =========================================================================

    /**
     * Assert\Type('int') при объединении int|Customer: int проходит, объект не собирается.
     */
    public function testTypeOverrideToIntAcceptsInt(): void
    {
        $browser = $this->postJson('/union-type/object/id-only', ['customer' => 42]);

        $this->assertResponseIsSuccessful();

        $data = $this->getJsonResponse($browser);

        $this->assertSame('int', $data['type']);
        $this->assertSame(42, $data['customer']);
    }

    /**
     * Assert\Type('int'): данные в виде объекта — ошибка валидации.
     */
    public function testTypeOverrideToIntRejectsObject(): void
    {
        $browser = $this->postJson('/union-type/object/id-only', [
            'customer' => ['name' => 'John Smith', 'email' => 'john@example.com'],
        ]);

        $this->assertResponseStatusCodeSame(422);
        $this->assertContains('customer', $this->getViolationPaths($browser));
    }
}

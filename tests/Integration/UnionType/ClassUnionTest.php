<?php

namespace Cryonighter\ValidRequestBundle\Tests\Integration\UnionType;

/**
 * Объединение нескольких классов (CardPayment|CryptoPayment).
 *
 * Без Assert\Type бандл не знает, какой класс инстанцировать, поэтому такая
 * конфигурация не поддерживается (ValidRequestException) и тестом не закрепляется.
 * Неоднозначность снимает Assert\Type — безусловный или по группам.
 */
class ClassUnionTest extends AbstractUnionTypeTestCase
{
    // =========================================================================
    // Один Assert\Type без группы
    // =========================================================================

    /**
     * Assert\Type(CardPayment) указывает на один из классов объединения — собирается он.
     */
    public function testTypeSelectsCardPayment(): void
    {
        $browser = $this->postJson('/union-type/class/with-type', [
            'method' => ['currency' => 'USD', 'cardNumber' => '4111111111111111'],
        ]);

        $this->assertResponseIsSuccessful();

        $data = $this->getJsonResponse($browser);

        $this->assertSame('CardPayment', $data['class']);
        $this->assertSame('4111111111111111', $data['fields']['cardNumber']);
    }

    /**
     * Данные другого класса объединения (CryptoPayment) не подходят выбранному классу:
     * ошибки на полях CardPayment — отсутствует cardNumber и лишнее walletAddress.
     */
    public function testDataOfOtherClassReceivesViolations(): void
    {
        $browser = $this->postJson('/union-type/class/with-type', [
            'method' => ['currency' => 'USD', 'walletAddress' => 'bc1qar0srrr7xfkvy5l643lydnw9re59gtzzwf5mdq'],
        ]);

        $this->assertResponseStatusCodeSame(422);

        $paths = $this->getViolationPaths($browser);

        $this->assertContains('method.cardNumber', $paths);
        $this->assertContains('method.walletAddress', $paths);
    }

    // =========================================================================
    // Два Assert\Type с группами
    // =========================================================================

    /**
     * Активна группа Card — собирается CardPayment.
     */
    public function testGroupCardBuildsCardPayment(): void
    {
        $browser = $this->postJson('/union-type/class/groups/card', [
            'method' => ['currency' => 'USD', 'cardNumber' => '4111111111111111'],
        ]);

        $this->assertResponseIsSuccessful();
        $this->assertSame('CardPayment', $this->getJsonResponse($browser)['class']);
    }

    /**
     * Активна группа Crypto — собирается CryptoPayment.
     */
    public function testGroupCryptoBuildsCryptoPayment(): void
    {
        $browser = $this->postJson('/union-type/class/groups/crypto', [
            'method' => ['currency' => 'USD', 'walletAddress' => 'bc1qar0srrr7xfkvy5l643lydnw9re59gtzzwf5mdq'],
        ]);

        $this->assertResponseIsSuccessful();
        $this->assertSame('CryptoPayment', $this->getJsonResponse($browser)['class']);
    }

    /**
     * Активна группа Card, но пришли данные CryptoPayment — ошибки валидации.
     */
    public function testGroupCardRejectsCryptoData(): void
    {
        $browser = $this->postJson('/union-type/class/groups/card', [
            'method' => ['currency' => 'USD', 'walletAddress' => 'bc1qar0srrr7xfkvy5l643lydnw9re59gtzzwf5mdq'],
        ]);

        $this->assertResponseStatusCodeSame(422);
        $this->assertContains('method.cardNumber', $this->getViolationPaths($browser));
    }
}

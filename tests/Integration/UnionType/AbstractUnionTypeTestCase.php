<?php

namespace Cryonighter\ValidRequestBundle\Tests\Integration\UnionType;

use Cryonighter\ValidRequestBundle\Tests\Integration\AbstractWebTestCase;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;

/**
 * Общая база для тестов объединённых типов.
 */
abstract class AbstractUnionTypeTestCase extends AbstractWebTestCase
{
    /**
     * Отправляет JSON-запрос и возвращает браузер с ответом.
     */
    protected function postJson(string $url, array $payload): KernelBrowser
    {
        $browser = $this->createBrowser();
        $browser->request(
            'POST',
            $url,
            server: $this->jsonServerVars(),
            content: json_encode($payload, JSON_THROW_ON_ERROR),
        );

        return $browser;
    }

    /**
     * Отправляет форму (application/x-www-form-urlencoded) и возвращает браузер с ответом.
     */
    protected function postForm(string $url, array $payload): KernelBrowser
    {
        $browser = $this->createBrowser();
        $browser->request('POST', $url, $payload);

        return $browser;
    }

    /**
     * Возвращает пути, по которым в ответе есть ошибки валидации.
     *
     * @return string[]
     */
    protected function getViolationPaths(KernelBrowser $browser): array
    {
        return array_column($this->getJsonResponse($browser)['errors'], 'property');
    }
}

<?php

namespace Cryonighter\ValidRequestBundle\Tests\Fixtures\Controller\UnionType;

use Cryonighter\ValidRequestBundle\Tests\Fixtures\DTO\UnionType\TypeOverrideAnyRequest;
use Cryonighter\ValidRequestBundle\Tests\Fixtures\DTO\UnionType\TypeOverrideRequest;
use Cryonighter\ValidRequestBundle\Tests\Fixtures\Controller\AbstractTestController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\ConstraintViolationListInterface;

class TypeOverrideUnionController extends AbstractTestController
{
    /**
     * Одно значение во все поля — тест смотрит, на каких полях есть ошибки.
     */
    #[Route('/union-type/override/matrix', methods: ['POST'])]
    public function matrix(
        ?TypeOverrideRequest $request,
        ?ConstraintViolationListInterface $violations,
    ): JsonResponse {
        if ($violations !== null) {
            return $this->createErrorResponse($violations);
        }

        return new JsonResponse(['ok' => true]);
    }

    #[Route('/union-type/override/any', methods: ['POST'])]
    public function any(
        ?TypeOverrideAnyRequest $request,
        ?ConstraintViolationListInterface $violations,
    ): JsonResponse {
        if ($violations !== null) {
            return $this->createErrorResponse($violations);
        }

        return new JsonResponse([
            'value' => $request?->value,
            'type' => get_debug_type($request?->value),
        ]);
    }
}

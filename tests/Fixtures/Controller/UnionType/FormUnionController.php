<?php

namespace Cryonighter\ValidRequestBundle\Tests\Fixtures\Controller\UnionType;

use Cryonighter\ValidRequestBundle\Tests\Fixtures\DTO\UnionType\FormNumberFloatRequest;
use Cryonighter\ValidRequestBundle\Tests\Fixtures\DTO\UnionType\FormNumberOrFlagRequest;
use Cryonighter\ValidRequestBundle\Tests\Fixtures\DTO\UnionType\FormNumberRequest;
use Cryonighter\ValidRequestBundle\Tests\Fixtures\DTO\UnionType\FormNumberStringRequest;
use Cryonighter\ValidRequestBundle\Tests\Fixtures\Controller\AbstractTestController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\ConstraintViolationListInterface;

class FormUnionController extends AbstractTestController
{
    #[Route('/union-type/form/number', methods: ['POST'])]
    public function number(
        ?FormNumberRequest $request,
        ?ConstraintViolationListInterface $violations,
    ): JsonResponse {
        if ($violations !== null) {
            return $this->createErrorResponse($violations);
        }

        return $this->describe($request?->quantity, $request?->price);
    }

    #[Route('/union-type/form/number-float', methods: ['POST'])]
    public function numberFloat(
        ?FormNumberFloatRequest $request,
        ?ConstraintViolationListInterface $violations,
    ): JsonResponse {
        if ($violations !== null) {
            return $this->createErrorResponse($violations);
        }

        return $this->describe($request?->quantity, $request?->price);
    }

    #[Route('/union-type/form/number-string', methods: ['POST'])]
    public function numberString(
        ?FormNumberStringRequest $request,
        ?ConstraintViolationListInterface $violations,
    ): JsonResponse {
        if ($violations !== null) {
            return $this->createErrorResponse($violations);
        }

        return $this->describe($request?->quantity, $request?->price);
    }

    #[Route('/union-type/form/number-or-flag', methods: ['POST'])]
    public function numberOrFlag(
        ?FormNumberOrFlagRequest $request,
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

    private function describe(mixed $quantity, mixed $price): JsonResponse
    {
        return new JsonResponse([
            'quantity' => $quantity,
            'quantityType' => get_debug_type($quantity),
            'price' => $price,
            'priceType' => get_debug_type($price),
        ]);
    }
}

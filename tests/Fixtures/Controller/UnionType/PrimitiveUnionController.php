<?php

namespace Cryonighter\ValidRequestBundle\Tests\Fixtures\Controller\UnionType;

use Cryonighter\ValidRequestBundle\Tests\Fixtures\DTO\UnionType\DefaultMixedPrimitiveRequest;
use Cryonighter\ValidRequestBundle\Tests\Fixtures\DTO\UnionType\MixedPrimitiveRequest;
use Cryonighter\ValidRequestBundle\Tests\Fixtures\DTO\UnionType\RequiredMixedPrimitiveRequest;
use Cryonighter\ValidRequestBundle\Tests\Fixtures\Controller\AbstractTestController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\ConstraintViolationListInterface;

class PrimitiveUnionController extends AbstractTestController
{
    #[Route('/union-type/primitive/mixed', methods: ['POST'])]
    public function mixed(
        ?MixedPrimitiveRequest $request,
        ?ConstraintViolationListInterface $violations,
    ): JsonResponse {
        if ($violations !== null) {
            return $this->createErrorResponse($violations);
        }

        return new JsonResponse([
            'value' => $request?->discount,
            'type' => get_debug_type($request?->discount),
        ]);
    }

    #[Route('/union-type/primitive/required', methods: ['POST'])]
    public function required(
        ?RequiredMixedPrimitiveRequest $request,
        ?ConstraintViolationListInterface $violations,
    ): JsonResponse {
        if ($violations !== null) {
            return $this->createErrorResponse($violations);
        }

        return new JsonResponse([
            'value' => $request?->reference,
            'type' => get_debug_type($request?->reference),
        ]);
    }

    #[Route('/union-type/primitive/default', methods: ['POST'])]
    public function default(
        DefaultMixedPrimitiveRequest $request,
        ?ConstraintViolationListInterface $violations,
    ): JsonResponse {
        if ($violations !== null) {
            return $this->createErrorResponse($violations);
        }

        return new JsonResponse([
            'value' => $request->limit,
            'type' => get_debug_type($request->limit),
        ]);
    }
}

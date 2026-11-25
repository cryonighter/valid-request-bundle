<?php

namespace Cryonighter\ValidRequestBundle\Tests\Fixtures\Controller\UnionType;

use Cryonighter\ValidRequestBundle\Tests\Fixtures\DTO\UnionType\CustomerIdOnlyRequest;
use Cryonighter\ValidRequestBundle\Tests\Fixtures\DTO\UnionType\CustomerRefRequest;
use Cryonighter\ValidRequestBundle\Tests\Fixtures\DTO\UnionType\NullableCustomerRefRequest;
use Cryonighter\ValidRequestBundle\Tests\Fixtures\Controller\AbstractTestController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\ConstraintViolationListInterface;

class ObjectUnionController extends AbstractTestController
{
    #[Route('/union-type/object/ref', methods: ['POST'])]
    public function ref(
        ?CustomerRefRequest $request,
        ?ConstraintViolationListInterface $violations,
    ): JsonResponse {
        if ($violations !== null) {
            return $this->createErrorResponse($violations);
        }

        return $this->describe($request?->customer);
    }

    #[Route('/union-type/object/nullable-ref', methods: ['POST'])]
    public function nullableRef(
        ?NullableCustomerRefRequest $request,
        ?ConstraintViolationListInterface $violations,
    ): JsonResponse {
        if ($violations !== null) {
            return $this->createErrorResponse($violations);
        }

        return $this->describe($request?->customer);
    }

    #[Route('/union-type/object/id-only', methods: ['POST'])]
    public function idOnly(
        ?CustomerIdOnlyRequest $request,
        ?ConstraintViolationListInterface $violations,
    ): JsonResponse {
        if ($violations !== null) {
            return $this->createErrorResponse($violations);
        }

        return $this->describe($request?->customer);
    }

    private function describe(mixed $customer): JsonResponse
    {
        return new JsonResponse([
            'type' => get_debug_type($customer),
            'customer' => is_object($customer) ? get_object_vars($customer) : $customer,
        ]);
    }
}

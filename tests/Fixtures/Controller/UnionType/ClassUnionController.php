<?php

namespace Cryonighter\ValidRequestBundle\Tests\Fixtures\Controller\UnionType;

use Cryonighter\ValidRequestBundle\Attribute\ValidRequest;
use Cryonighter\ValidRequestBundle\Tests\Fixtures\DTO\UnionType\ClassUnionWithGroupsRequest;
use Cryonighter\ValidRequestBundle\Tests\Fixtures\DTO\UnionType\ClassUnionWithTypeRequest;
use Cryonighter\ValidRequestBundle\Tests\Fixtures\Controller\AbstractTestController;
use ReflectionClass;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\ConstraintViolationListInterface;

class ClassUnionController extends AbstractTestController
{
    #[Route('/union-type/class/with-type', methods: ['POST'])]
    public function withType(
        #[ValidRequest]
        ClassUnionWithTypeRequest $request,
        ?ConstraintViolationListInterface $violations,
    ): JsonResponse {
        if ($violations !== null) {
            return $this->createErrorResponse($violations);
        }

        return $this->describe($request->method);
    }

    #[Route('/union-type/class/groups/card', methods: ['POST'])]
    public function groupsCard(
        #[ValidRequest(groups: ['Default', 'Card'])]
        ClassUnionWithGroupsRequest $request,
        ?ConstraintViolationListInterface $violations,
    ): JsonResponse {
        if ($violations !== null) {
            return $this->createErrorResponse($violations);
        }

        return $this->describe($request->method);
    }

    #[Route('/union-type/class/groups/crypto', methods: ['POST'])]
    public function groupsCrypto(
        #[ValidRequest(groups: ['Default', 'Crypto'])]
        ClassUnionWithGroupsRequest $request,
        ?ConstraintViolationListInterface $violations,
    ): JsonResponse {
        if ($violations !== null) {
            return $this->createErrorResponse($violations);
        }

        return $this->describe($request->method);
    }

    private function describe(object $method): JsonResponse
    {
        return new JsonResponse([
            'class' => new ReflectionClass($method)->getShortName(),
            'fields' => get_object_vars($method),
        ]);
    }
}

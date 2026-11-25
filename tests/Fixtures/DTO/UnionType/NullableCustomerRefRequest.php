<?php

namespace Cryonighter\ValidRequestBundle\Tests\Fixtures\DTO\UnionType;

use Cryonighter\ValidRequestBundle\Attribute\ValidRequest;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * То же, что CustomerRefRequest, но клиент необязателен (null).
 */
#[ValidRequest]
class NullableCustomerRefRequest
{
    public function __construct(
        #[Assert\Valid]
        public int|Customer|null $customer,
    ) {}
}

<?php

namespace Cryonighter\ValidRequestBundle\Tests\Fixtures\DTO\UnionType;

use Cryonighter\ValidRequestBundle\Attribute\ValidRequest;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Клиент заказа: либо идентификатор существующего клиента (int),
 * либо данные нового клиента (объект).
 */
#[ValidRequest]
class CustomerRefRequest
{
    public function __construct(
        #[Assert\Valid]
        public int|Customer $customer,
    ) {}
}

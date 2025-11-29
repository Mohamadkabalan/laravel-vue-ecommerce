<?php

namespace Extensions\CartRule\Repositories;

use Extensions\Core\Eloquent\Repository;

class CartRuleCustomerRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return 'Extensions\CartRule\Contracts\CartRuleCustomer';
    }
}

<?php

namespace Extensions\CartRule\Repositories;

use Extensions\Core\Eloquent\Repository;

class CartRuleCouponUsageRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return 'Extensions\CartRule\Contracts\CartRuleCouponUsage';
    }
}

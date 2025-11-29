<?php

namespace Extensions\Checkout\Repositories;

use Extensions\Core\Eloquent\Repository;

class CartRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return 'Extensions\Checkout\Contracts\Cart';
    }
}

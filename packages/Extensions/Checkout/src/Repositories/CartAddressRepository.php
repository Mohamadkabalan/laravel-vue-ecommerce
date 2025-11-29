<?php

namespace Extensions\Checkout\Repositories;

use Extensions\Core\Eloquent\Repository;

class CartAddressRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return 'Extensions\Checkout\Contracts\CartAddress';
    }
}

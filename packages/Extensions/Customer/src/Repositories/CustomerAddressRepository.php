<?php

namespace Extensions\Customer\Repositories;

use Extensions\Core\Eloquent\Repository;
use Extensions\Customer\Contracts\CustomerAddress;

class CustomerAddressRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return CustomerAddress::class;
    }
}

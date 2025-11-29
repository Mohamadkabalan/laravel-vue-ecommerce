<?php

namespace Extensions\Customer\Repositories;

use Extensions\Core\Eloquent\Repository;

class CustomerGroupRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return 'Extensions\Customer\Contracts\CustomerGroup';
    }
}

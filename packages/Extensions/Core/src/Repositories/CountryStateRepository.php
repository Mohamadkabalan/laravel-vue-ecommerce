<?php

namespace Extensions\Core\Repositories;

use Extensions\Core\Eloquent\Repository;

class CountryStateRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return 'Extensions\Core\Contracts\CountryState';
    }
}

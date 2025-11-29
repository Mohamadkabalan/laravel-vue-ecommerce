<?php

namespace Extensions\Core\Repositories;

use Extensions\Core\Eloquent\Repository;

class CountryRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return 'Extensions\Core\Contracts\Country';
    }
}

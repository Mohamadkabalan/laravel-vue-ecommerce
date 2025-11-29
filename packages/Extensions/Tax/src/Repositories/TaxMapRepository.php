<?php

namespace Extensions\Tax\Repositories;

use Extensions\Core\Eloquent\Repository;

class TaxMapRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return 'Extensions\Tax\Contracts\TaxMap';
    }
}

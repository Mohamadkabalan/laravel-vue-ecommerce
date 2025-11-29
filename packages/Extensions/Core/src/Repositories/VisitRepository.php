<?php

namespace Extensions\Core\Repositories;

use Extensions\Core\Eloquent\Repository;

class VisitRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return 'Extensions\Core\Contracts\Visit';
    }
}

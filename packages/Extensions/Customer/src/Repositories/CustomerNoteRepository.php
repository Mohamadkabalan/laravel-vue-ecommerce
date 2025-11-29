<?php

namespace Extensions\Customer\Repositories;

use Extensions\Core\Eloquent\Repository;

class CustomerNoteRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return 'Extensions\Customer\Contracts\CustomerNote';
    }
}

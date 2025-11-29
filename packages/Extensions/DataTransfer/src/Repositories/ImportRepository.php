<?php

namespace Extensions\DataTransfer\Repositories;

use Extensions\Core\Eloquent\Repository;
use Extensions\DataTransfer\Contracts\Import;

class ImportRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return Import::class;
    }
}

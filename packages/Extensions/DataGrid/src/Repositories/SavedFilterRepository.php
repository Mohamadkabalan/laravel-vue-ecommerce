<?php

namespace Extensions\DataGrid\Repositories;

use Extensions\Core\Eloquent\Repository;
use Extensions\DataGrid\Contracts\SavedFilter;

class SavedFilterRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return SavedFilter::class;
    }
}

<?php

namespace Extensions\Marketing\Repositories;

use Extensions\Core\Eloquent\Repository;

class SearchTermRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return 'Extensions\Marketing\Contracts\SearchTerm';
    }
}

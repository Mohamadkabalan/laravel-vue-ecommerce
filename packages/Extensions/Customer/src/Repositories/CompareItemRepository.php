<?php

namespace Extensions\Customer\Repositories;

use Extensions\Core\Eloquent\Repository;
use Extensions\Customer\Contracts\CompareItem;

class CompareItemRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return CompareItem::class;
    }
}

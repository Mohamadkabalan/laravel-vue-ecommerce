<?php

namespace Extensions\Inventory\Repositories;

use Extensions\Core\Eloquent\Repository;

class InventorySourceRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return 'Extensions\Inventory\Contracts\InventorySource';
    }
}

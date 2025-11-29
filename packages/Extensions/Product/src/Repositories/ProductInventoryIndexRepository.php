<?php

namespace Extensions\Product\Repositories;

use Extensions\Core\Eloquent\Repository;

class ProductInventoryIndexRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return 'Extensions\Product\Contracts\ProductInventoryIndex';
    }
}

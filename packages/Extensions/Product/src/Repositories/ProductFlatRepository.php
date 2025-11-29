<?php

namespace Extensions\Product\Repositories;

use Extensions\Core\Eloquent\Repository;

class ProductFlatRepository extends Repository
{
    /**
     * Specify model.
     */
    public function model(): string
    {
        return 'Extensions\Product\Contracts\ProductFlat';
    }
}

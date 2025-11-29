<?php

namespace Extensions\Product\Repositories;

class ProductVideoRepository extends ProductMediaRepository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return 'Extensions\Product\Contracts\ProductVideo';
    }
}

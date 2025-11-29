<?php

namespace Extensions\Product\Repositories;

class ProductImageRepository extends ProductMediaRepository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return 'Extensions\Product\Contracts\ProductImage';
    }
}

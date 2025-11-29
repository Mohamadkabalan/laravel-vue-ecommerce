<?php

namespace Extensions\Product\Facades;

use Illuminate\Support\Facades\Facade;
use Extensions\Product\ProductImage as BaseProductImage;

class ProductImage extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return BaseProductImage::class;
    }
}

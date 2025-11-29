<?php

use Extensions\Product\Facades\ProductImage;
use Extensions\Product\Facades\ProductVideo;
use Extensions\Product\Helpers\Toolbar;

if (! function_exists('product_image')) {
    /**
     * Product image helper.
     *
     * @return \Extensions\Product\ProductImage
     */
    function product_image()
    {
        return ProductImage::getFacadeRoot();
    }
}

if (! function_exists('product_video')) {
    /**
     * Product video helper.
     *
     * @return \Extensions\Product\ProductVideo
     */
    function product_video()
    {
        return ProductVideo::getFacadeRoot();
    }
}

if (! function_exists('product_toolbar')) {
    /**
     * Product tolbar helper.
     *
     * @return \Extensions\Product\Helpers\Toolbar
     */
    function product_toolbar()
    {
        return app()->make(Toolbar::class);
    }
}

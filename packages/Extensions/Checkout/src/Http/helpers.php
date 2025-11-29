<?php

use Extensions\Checkout\Facades\Cart;

if (! function_exists('cart')) {
    /**
     * Cart helper.
     *
     * @return \Extensions\Checkout\Cart
     */
    function cart()
    {
        return Cart::getFacadeRoot();
    }
}

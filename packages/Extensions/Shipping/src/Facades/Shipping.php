<?php

namespace Extensions\Shipping\Facades;

use Illuminate\Support\Facades\Facade;
use Extensions\Shipping\Shipping as BaseShipping;

class Shipping extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return BaseShipping::class;
    }
}

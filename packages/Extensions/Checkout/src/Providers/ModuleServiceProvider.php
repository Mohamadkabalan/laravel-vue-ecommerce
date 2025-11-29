<?php

namespace Extensions\Checkout\Providers;

use Extensions\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \Extensions\Checkout\Models\Cart::class,
        \Extensions\Checkout\Models\CartAddress::class,
        \Extensions\Checkout\Models\CartItem::class,
        \Extensions\Checkout\Models\CartPayment::class,
        \Extensions\Checkout\Models\CartShippingRate::class,
    ];
}

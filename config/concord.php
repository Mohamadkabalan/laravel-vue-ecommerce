<?php

return [

    /**
     * The path of the convention file.
     */
    'convention' => Extensions\Core\CoreConvention::class,

    /**
     * Example:
     *
     * VendorA\ModuleX\Providers\ModuleServiceProvider::class,
     * VendorB\ModuleY\Providers\ModuleServiceProvider::class,
     */
    'modules' => [
        \Extensions\Admin\Providers\ModuleServiceProvider::class,
        \Extensions\Attribute\Providers\ModuleServiceProvider::class,
        \Extensions\BookingProduct\Providers\ModuleServiceProvider::class,
        \Extensions\CMS\Providers\ModuleServiceProvider::class,
        \Extensions\CartRule\Providers\ModuleServiceProvider::class,
        \Extensions\CatalogRule\Providers\ModuleServiceProvider::class,
        \Extensions\Category\Providers\ModuleServiceProvider::class,
        \Extensions\Checkout\Providers\ModuleServiceProvider::class,
        \Extensions\Core\Providers\ModuleServiceProvider::class,
        \Extensions\Customer\Providers\ModuleServiceProvider::class,
        \Extensions\DataGrid\Providers\ModuleServiceProvider::class,
        \Extensions\DataTransfer\Providers\ModuleServiceProvider::class,
        \Extensions\GDPR\Providers\ModuleServiceProvider::class,
        \Extensions\Inventory\Providers\ModuleServiceProvider::class,
        \Extensions\Marketing\Providers\ModuleServiceProvider::class,
        \Extensions\Notification\Providers\ModuleServiceProvider::class,
        \Extensions\Payment\Providers\ModuleServiceProvider::class,
        \Extensions\Paypal\Providers\ModuleServiceProvider::class,
        \Extensions\Product\Providers\ModuleServiceProvider::class,
        \Extensions\Rule\Providers\ModuleServiceProvider::class,
        \Extensions\Sales\Providers\ModuleServiceProvider::class,
        \Extensions\Shipping\Providers\ModuleServiceProvider::class,
        \Extensions\Shop\Providers\ModuleServiceProvider::class,
        \Extensions\Sitemap\Providers\ModuleServiceProvider::class,
        \Extensions\SocialLogin\Providers\ModuleServiceProvider::class,
        \Extensions\Tax\Providers\ModuleServiceProvider::class,
        \Extensions\Theme\Providers\ModuleServiceProvider::class,
        \Extensions\User\Providers\ModuleServiceProvider::class,
    ],

];

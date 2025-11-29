<?php

namespace Extensions\Customer\Providers;

use Extensions\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \Extensions\Customer\Models\CompareItem::class,
        \Extensions\Customer\Models\Customer::class,
        \Extensions\Customer\Models\CustomerAddress::class,
        \Extensions\Customer\Models\CustomerGroup::class,
        \Extensions\Customer\Models\CustomerNote::class,
        \Extensions\Customer\Models\Wishlist::class,
    ];
}

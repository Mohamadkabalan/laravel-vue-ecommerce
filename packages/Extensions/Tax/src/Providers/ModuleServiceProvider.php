<?php

namespace Extensions\Tax\Providers;

use Extensions\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \Extensions\Tax\Models\TaxCategory::class,
        \Extensions\Tax\Models\TaxMap::class,
        \Extensions\Tax\Models\TaxRate::class,
    ];
}

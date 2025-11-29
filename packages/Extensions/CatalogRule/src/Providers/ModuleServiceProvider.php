<?php

namespace Extensions\CatalogRule\Providers;

use Extensions\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \Extensions\CatalogRule\Models\CatalogRule::class,
        \Extensions\CatalogRule\Models\CatalogRuleProduct::class,
        \Extensions\CatalogRule\Models\CatalogRuleProductPrice::class,
    ];
}

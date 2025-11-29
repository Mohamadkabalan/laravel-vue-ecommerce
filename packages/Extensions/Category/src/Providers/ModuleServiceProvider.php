<?php

namespace Extensions\Category\Providers;

use Extensions\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \Extensions\Category\Models\Category::class,
        \Extensions\Category\Models\CategoryTranslation::class,
    ];
}

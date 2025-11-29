<?php

namespace Extensions\Theme\Providers;

use Extensions\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Define the models
     *
     * @var array
     */
    protected $models = [
        \Extensions\Theme\Models\ThemeCustomization::class,
        \Extensions\Theme\Models\ThemeCustomizationTranslation::class,
    ];
}

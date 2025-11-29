<?php

namespace Extensions\Attribute\Providers;

use Extensions\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \Extensions\Attribute\Models\Attribute::class,
        \Extensions\Attribute\Models\AttributeFamily::class,
        \Extensions\Attribute\Models\AttributeGroup::class,
        \Extensions\Attribute\Models\AttributeOption::class,
        \Extensions\Attribute\Models\AttributeOptionTranslation::class,
        \Extensions\Attribute\Models\AttributeTranslation::class,
    ];
}

<?php

namespace Extensions\User\Providers;

use Extensions\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \Extensions\User\Models\Admin::class,
        \Extensions\User\Models\Role::class,
    ];
}

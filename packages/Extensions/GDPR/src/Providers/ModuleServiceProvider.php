<?php

namespace Extensions\GDPR\Providers;

use Extensions\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \Extensions\GDPR\Models\GDPRDataRequest::class,
    ];
}

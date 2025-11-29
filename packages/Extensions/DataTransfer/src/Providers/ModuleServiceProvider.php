<?php

namespace Extensions\DataTransfer\Providers;

use Extensions\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \Extensions\DataTransfer\Models\Import::class,
        \Extensions\DataTransfer\Models\ImportBatch::class,
    ];
}

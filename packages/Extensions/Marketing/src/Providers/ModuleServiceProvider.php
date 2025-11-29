<?php

namespace Extensions\Marketing\Providers;

use Extensions\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \Extensions\Marketing\Models\Campaign::class,
        \Extensions\Marketing\Models\Event::class,
        \Extensions\Marketing\Models\SearchSynonym::class,
        \Extensions\Marketing\Models\SearchTerm::class,
        \Extensions\Marketing\Models\Template::class,
        \Extensions\Marketing\Models\URLRewrite::class,
    ];
}

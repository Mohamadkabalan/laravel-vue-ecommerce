<?php

namespace Extensions\CatalogRule\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event handler mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        'promotions.catalog_rule.create.after'  => [
            'Extensions\CatalogRule\Listeners\CatalogRule@afterUpdateCreate',
        ],

        'promotions.catalog_rule.update.after'  => [
            'Extensions\CatalogRule\Listeners\CatalogRule@afterUpdateCreate',
        ],

        'promotions.catalog_rule.update.before'  => [
            'Extensions\CatalogRule\Listeners\CatalogRule@beforeUpdate',
        ],

        'promotions.catalog_rule.delete.before'  => [
            'Extensions\CatalogRule\Listeners\CatalogRule@beforeDelete',
        ],

        'catalog.product.update.after'  => [
            'Extensions\CatalogRule\Listeners\Product@afterUpdate',
        ],
    ];
}

<?php

namespace Extensions\Product\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event handler mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        'catalog.product.create.after'  => [
            'Extensions\Product\Listeners\Product@afterCreate',
        ],
        'catalog.product.update.after'  => [
            'Extensions\Product\Listeners\Product@afterUpdate',
        ],
        'catalog.product.delete.before' => [
            'Extensions\Product\Listeners\Product@beforeDelete',
        ],
        'checkout.order.save.after'     => [
            'Extensions\Product\Listeners\Order@afterCancelOrCreate',
        ],
        'sales.order.cancel.after'      => [
            'Extensions\Product\Listeners\Order@afterCancelOrCreate',
        ],
        'sales.refund.save.after'       => [
            'Extensions\Product\Listeners\Refund@afterCreate',
        ],
    ];
}

<?php

namespace Extensions\FPC\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event handler mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        'catalog.product.update.after'  => [
            'Extensions\FPC\Listeners\Product@afterUpdate',
        ],

        'catalog.product.delete.before' => [
            'Extensions\FPC\Listeners\Product@beforeDelete',
        ],

        'catalog.category.update.after' => [
            'Extensions\FPC\Listeners\Category@afterUpdate',
        ],

        'catalog.category.delete.before' => [
            'Extensions\FPC\Listeners\Category@beforeDelete',
        ],

        'customer.review.update.after' => [
            'Extensions\FPC\Listeners\Review@afterUpdate',
        ],

        'customer.review.delete.before' => [
            'Extensions\FPC\Listeners\Review@beforeDelete',
        ],

        'checkout.order.save.after'     => [
            'Extensions\FPC\Listeners\Order@afterCancelOrCreate',
        ],

        'sales.order.cancel.after'      => [
            'Extensions\FPC\Listeners\Order@afterCancelOrCreate',
        ],

        'sales.refund.save.after'       => [
            'Extensions\FPC\Listeners\Refund@afterCreate',
        ],

        'cms.page.update.after' => [
            'Extensions\FPC\Listeners\Page@afterUpdate',
        ],

        'cms.page.delete.before' => [
            'Extensions\FPC\Listeners\Page@beforeDelete',
        ],

        'theme_customization.create.after' => [
            'Extensions\FPC\Listeners\ThemeCustomization@afterCreate',
        ],

        'theme_customization.update.after' => [
            'Extensions\FPC\Listeners\ThemeCustomization@afterUpdate',
        ],

        'theme_customization.delete.before' => [
            'Extensions\FPC\Listeners\ThemeCustomization@beforeDelete',
        ],

        'core.channel.update.after' => [
            'Extensions\FPC\Listeners\Channel@afterUpdate',
        ],

        'core.configuration.save.after' => [
            'Extensions\FPC\Listeners\CoreConfig@afterUpdate',
        ],

        'marketing.search_seo.url_rewrites.update.after' => [
            'Extensions\FPC\Listeners\URLRewrite@afterUpdate',
        ],

        'marketing.search_seo.url_rewrites.delete.before' => [
            'Extensions\FPC\Listeners\URLRewrite@beforeDelete',
        ],
    ];
}

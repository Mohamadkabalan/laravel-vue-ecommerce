<?php

namespace Extensions\Category\Providers;

use Illuminate\Support\ServiceProvider;
use Extensions\Category\Models\CategoryProxy;
use Extensions\Category\Observers\CategoryObserver;

class CategoryServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');

        CategoryProxy::observe(CategoryObserver::class);
    }
}

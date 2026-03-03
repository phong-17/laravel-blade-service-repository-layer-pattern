<?php

namespace App\Providers;

use App\Services\MenuItemService;
use Illuminate\Support\ServiceProvider;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Repositories\Menu\MenuRepository;
use App\Repositories\MenuItem\MenuItemRepository;
use App\Services\MenuService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register Repository Layer
        $this->app->singleton(MenuRepository::class, function ($app) {
            return new MenuRepository(new Menu());
        });

        $this->app->singleton(MenuItemRepository::class, function ($app) {
            return new MenuItemRepository(new MenuItem());
        });

        // Register Service Layer
        $this->app->singleton(MenuService::class, function ($app) {
            return new MenuService($app->make(MenuRepository::class));
        });

        $this->app->singleton(MenuItemService::class, function ($app) {
            return new MenuItemService($app->make(MenuItemRepository::class));
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}

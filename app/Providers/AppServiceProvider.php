<?php

namespace App\Providers;

use App\Services\Cart;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(Cart::class, fn ($app) => new Cart($app['session.store']));
    }

    public function boot(): void
    {
        Paginator::defaultView('pagination.zesty');
        Paginator::defaultSimpleView('pagination.zesty');

        view()->composer('layouts.app', function ($view) {
            $view->with('cartCount', request()->hasSession() ? app(Cart::class)->count() : 0);
        });
    }
}

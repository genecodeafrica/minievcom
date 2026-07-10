<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(['components.layouts.storefront', 'components.layouts.app', 'layouts.storefront'], function ($view) {
            $view->with([
                'sharedCategories' => Category::orderBy('name')->get(),
                'sharedCartCount' => collect(session('cart', []))->sum('quantity'),
            ]);
        });
    }
}

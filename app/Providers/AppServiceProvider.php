<?php

namespace App\Providers;

use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Schema::defaultStringLength(191);

        View::composer('*', function ($view) {
            $lowStockCount = 0;

            if (Auth::check()) {
                $lowStockCount = Product::where('user_id', Auth::id())
                    ->where('stock', '<', 5)
                    ->count();
            }

            $view->with('lowStockCount', $lowStockCount);
        });
    }
}
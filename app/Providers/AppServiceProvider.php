<?php

namespace App\Providers;

use App\Models\Product;
use Illuminate\Support\Facades\Auth;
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
        // Kirim jumlah produk stok menipis/habis ke layout utama untuk badge notifikasi sidebar
        View::composer('layouts.app', function ($view) {
            $lowStockBadgeCount = 0;

            if (Auth::check() && Auth::user()->tenant_id) {
                $lowStockBadgeCount = Product::forTenant(Auth::user()->tenant_id)
                    ->lowStock()
                    ->count();
            }

            $view->with('lowStockBadgeCount', $lowStockBadgeCount);
        });
    }
}
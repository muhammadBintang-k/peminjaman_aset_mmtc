<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use Illuminate\Support\Facades\Schema;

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
        Schema::defaultStringLength(191);

        \Illuminate\Support\Facades\View::composer('layouts.admin', function ($view) {
            $pendingLoansCount = \App\Models\Peminjaman::where('status', 'Menunggu')->count();
            $maintenanceAssetsCount = \App\Models\Asset::where('status_pemeliharaan', '!=', 'baik')->count();
            
            $view->with('pendingLoansCount', $pendingLoansCount)
                 ->with('maintenanceAssetsCount', $maintenanceAssetsCount);
        });
    }
}

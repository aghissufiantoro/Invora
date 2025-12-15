<?php

namespace App\Providers;

use App\Models\BarangMasuk;
use App\Models\Pos;
use App\Models\Retur;
use App\Observers\BarangMasukObserver;
use App\Observers\PosObserver;
use App\Observers\ReturObserver;
use Illuminate\Support\ServiceProvider;
use App\Services\NotificationService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(NotificationService::class, function ($app) {
            return new NotificationService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register observers untuk otomatis tracking stock
        BarangMasuk::observe(BarangMasukObserver::class);
        Pos::observe(PosObserver::class);
        Retur::observe(ReturObserver::class);
    }
}
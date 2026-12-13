<?php

namespace App\Providers;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Route;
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
        // URL berbahasa Indonesia: /admin/produk/tambah dan /admin/produk/{id}/ubah
        Route::resourceVerbs(['create' => 'tambah', 'edit' => 'ubah']);

        Carbon::setLocale(config('app.locale'));
    }
}

<?php

namespace App\Providers;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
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

        // Di hosting ber-HTTPS semua tautan dan aset dibuat dengan https://, termasuk bila
        // SSL ditangani proxy seperti Cloudflare, agar CSS, JS, dan foto tidak diblokir browser.
        if ($this->app->isProduction() && str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }
    }
}

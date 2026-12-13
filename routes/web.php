<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OutletController;
use Illuminate\Support\Facades\Route;

// Halaman pelanggan (tanpa akun)
Route::get('/', HomeController::class)->name('home');
Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog');
Route::get('/produk/{product:slug}', [CatalogController::class, 'show'])->name('product');
Route::get('/produk/{product:slug}/estimasi', [CatalogController::class, 'estimate'])->name('estimate');
Route::get('/cabang', OutletController::class)->name('outlets');
Route::redirect('/outlet', '/cabang');

// Halaman admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [Admin\AuthController::class, 'create'])->name('login');
        Route::post('login', [Admin\AuthController::class, 'store'])->middleware('throttle:10,1');
    });

    Route::middleware('auth')->group(function () {
        Route::post('logout', [Admin\AuthController::class, 'destroy'])->name('logout');
        Route::get('/', Admin\DashboardController::class)->name('dashboard');

        Route::resource('kategori', Admin\CategoryController::class)
            ->only(['index', 'store', 'update', 'destroy'])
            ->parameters(['kategori' => 'category']);

        Route::resource('produk', Admin\ProductController::class)
            ->except(['show'])
            ->parameters(['produk' => 'product']);

        Route::get('bahan', [Admin\MaterialController::class, 'index'])->name('bahan.index');
        Route::post('bahan', [Admin\MaterialController::class, 'store'])->name('bahan.store');
        Route::put('bahan/{material}', [Admin\MaterialController::class, 'update'])->name('bahan.update');
        Route::delete('bahan/{material}', [Admin\MaterialController::class, 'destroy'])->name('bahan.destroy');

        // Cabang & kontak: admin hanya dapat mengubah cabangnya sendiri.
        Route::get('cabang', [Admin\OutletController::class, 'index'])->name('outlet.index');
        Route::put('cabang/{outlet}', [Admin\OutletController::class, 'update'])->name('outlet.update');

        Route::get('kata-sandi', [Admin\PasswordController::class, 'edit'])->name('password.edit');
        Route::put('kata-sandi', [Admin\PasswordController::class, 'update'])->name('password.update');
    });
});
